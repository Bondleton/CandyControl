<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');
            $table->foreignId('proveedor_id')->nullable()->constrained('proveedores')->onDelete('set null');
            $table->string('numero_lote', 50);
            $table->integer('cantidad_inicial');
            $table->integer('cantidad_actual')->default(0);
            $table->date('fecha_produccion')->nullable();
            $table->date('fecha_caducidad');
            $table->date('fecha_recepcion');
            $table->decimal('costo_unitario', 10, 2)->default(0.00);
            $table->string('estado', 20)->default('disponible');
            $table->text('notas')->nullable();
            $table->timestamps();

            $table->index('fecha_caducidad');
            $table->index('estado');
            $table->index('numero_lote');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lotes');
    }
};
