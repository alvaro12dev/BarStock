<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('distribuidores', function (Blueprint $table) {
        $table->id();
        $table->string('nombre');
        $table->string('contacto')->nullable();
        $table->string('telefono', 20)->nullable();
        $table->text('observaciones')->nullable();
        $table->boolean('activo')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
  public function down(): void
{
    Schema::dropIfExists('distribuidores');
}

};