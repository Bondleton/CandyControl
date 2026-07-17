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
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('restrict');
            $table->string('codigo_barras', 50)->unique();
            $table->string('sku', 50)->nullable()->unique();
            $table->string('nombre', 200);
            $table->text('descripcion')->nullable();
            $table->decimal('precio_compra', 10, 2)->default(0.00);
            $table->decimal('precio_venta', 10, 2);
            $table->decimal('precio_mayoreo', 10, 2)->nullable();
            $table->integer('cantidad_minima_mayoreo')->default(0);
            $table->integer('stock_minimo')->default(10);
            $table->integer('stock_maximo')->default(999);
            $table->string('unidad_medida', 20)->default('pieza');
            $table->decimal('peso_gramos', 8, 2)->nullable();
            $table->string('contenido_neto', 50)->nullable();
            $table->date('fecha_caducidad')->nullable();
            $table->integer('dias_garantia')->default(0);
            $table->binary('imagen')->nullable();
            $table->string('imagen_tipo', 10)->nullable();
            $table->integer('imagen_tamano')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('nombre');
            $table->index('activo');
            $table->index('fecha_caducidad');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
