<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos_sucursales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');
            $table->foreignId('sucursal_id')->constrained('sucursales')->onDelete('cascade');
            $table->integer('stock_actual')->default(0);
            $table->integer('stock_minimo')->default(10);
            $table->integer('stock_maximo')->default(999);
            $table->string('ubicacion_almacen', 50)->nullable();
            $table->timestamp('ultima_actualizacion')->useCurrent();
            $table->timestamps();

            $table->unique(['producto_id', 'sucursal_id'], 'uk_producto_sucursal');
            $table->index('sucursal_id');
            $table->index('stock_actual');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos_sucursales');
    }
};
