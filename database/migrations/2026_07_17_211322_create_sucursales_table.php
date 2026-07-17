<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sucursales', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->string('codigo', 10)->unique();
            $table->text('direccion')->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('encargado', 150)->nullable();
            $table->boolean('es_central')->default(false);
            $table->time('horario_apertura')->nullable();
            $table->time('horario_cierre')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('codigo');
            $table->index('activo');
            $table->index('es_central');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sucursales');
    }
};
