<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('plantillas_inventario')) {
            Schema::create('plantillas_inventario', function (Blueprint $table) {
                $table->id();
                $table->string('nombre');
                $table->text('descripcion')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('plantilla_inventario_producto')) {
            Schema::create('plantilla_inventario_producto', function (Blueprint $table) {
                $table->id();
                $table->foreignId('plantilla_inventario_id');
                $table->foreignId('producto_id');
                $table->foreign('plantilla_inventario_id', 'plantilla_producto_plantilla_fk')
                    ->references('id')->on('plantillas_inventario')->cascadeOnDelete();
                $table->foreign('producto_id', 'plantilla_producto_producto_fk')
                    ->references('id')->on('productos')->cascadeOnDelete();
                $table->unique(['plantilla_inventario_id', 'producto_id'], 'plantilla_producto_unique');
            });
        } else {
            // Una creación previa puede haber dejado la tabla e incluso sus FK listas,
            // pero fallar al crear el UNIQUE. Comprueba columnas antes de reparar.
            $columns = Schema::getColumnListing('plantilla_inventario_producto');
            foreach (['plantilla_inventario_id', 'producto_id'] as $column) {
                if (! in_array($column, $columns, true)) {
                    Schema::table('plantilla_inventario_producto', fn (Blueprint $table) => $table->foreignId($column));
                }
            }

            if (! $this->hasUniqueProductPair()) {
                Schema::table('plantilla_inventario_producto', function (Blueprint $table) {
                    $table->unique(['plantilla_inventario_id', 'producto_id'], 'plantilla_producto_unique');
                });
            }

            $foreignKeys = DB::select(
                'SELECT COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL',
                ['plantilla_inventario_producto'],
            );
            $foreignKeyColumns = array_map(fn ($key) => $key->COLUMN_NAME, $foreignKeys);

            if (! in_array('plantilla_inventario_id', $foreignKeyColumns, true)) {
                Schema::table('plantilla_inventario_producto', function (Blueprint $table) {
                    $table->foreign('plantilla_inventario_id', 'plantilla_producto_plantilla_fk')
                        ->references('id')->on('plantillas_inventario')->cascadeOnDelete();
                });
            }
            if (! in_array('producto_id', $foreignKeyColumns, true)) {
                Schema::table('plantilla_inventario_producto', function (Blueprint $table) {
                    $table->foreign('producto_id', 'plantilla_producto_producto_fk')
                        ->references('id')->on('productos')->cascadeOnDelete();
                });
            }
        }
    }

    private function hasUniqueProductPair(): bool
    {
        $indexes = DB::select('SHOW INDEX FROM plantilla_inventario_producto');
        $uniqueGroups = [];

        foreach ($indexes as $index) {
            if ((int) $index->Non_unique === 0) {
                $uniqueGroups[$index->Key_name][(int) $index->Seq_in_index] = $index->Column_name;
            }
        }

        foreach ($uniqueGroups as $columns) {
            ksort($columns);
            if (array_values($columns) === ['plantilla_inventario_id', 'producto_id']) {
                return true;
            }
        }

        return false;
    }

    public function down(): void
    {
        Schema::dropIfExists('plantilla_inventario_producto');
        Schema::dropIfExists('plantillas_inventario');
    }
};
