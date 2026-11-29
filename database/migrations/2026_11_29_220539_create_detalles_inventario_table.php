<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalles_inventario', function (Blueprint $table) {
            $table->id();

            // Relaciones
            $table->foreignId('inventario_id')
                ->constrained('inventarios')
                ->cascadeOnDelete();

            $table->foreignId('producto_id')
                ->constrained('productos')
                ->restrictOnDelete();

            // Cantidad registrada
            $table->decimal('cantidad', 10, 3)->default(0);

            $table->text('observaciones')->nullable();

            $table->timestamps();

            // Un producto solo puede aparecer una vez por inventario
            $table->unique(['inventario_id', 'producto_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalles_inventario');
    }
};