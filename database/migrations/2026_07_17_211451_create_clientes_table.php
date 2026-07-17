<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 200);
            $table->string('email', 100)->nullable()->unique();
            $table->string('telefono', 20)->nullable();
            $table->text('direccion')->nullable();
            $table->string('rfc', 15)->nullable()->unique();
            $table->string('tipo', 20)->default('regular');
            $table->integer('puntos_acumulados')->default(0);
            $table->decimal('total_compras', 12, 2)->default(0.00);
            $table->timestamp('ultima_compra')->nullable();
            $table->text('notas')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index('nombre');
            $table->index('email');
            $table->index('tipo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
