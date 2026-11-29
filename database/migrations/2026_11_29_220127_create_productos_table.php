<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();

            // Relaciones
            $table->foreignId('distribuidor_id')
                ->constrained('distribuidores')
                ->restrictOnDelete();

            $table->foreignId('categoria_id')
                ->constrained('categorias')
                ->restrictOnDelete();

            // Información del producto
            $table->string('nombre');
            $table->enum('unidad_medida', ['kg', 'g', 'L', 'ml', 'unidades']);
            $table->text('observaciones')->nullable();
            $table->boolean('activo')->default(true);

            $table->timestamps();

            // Evitar productos duplicados del mismo distribuidor
            $table->unique(['distribuidor_id', 'nombre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};