<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->unique();
            $table->string('slug', 100)->unique();
            $table->text('descripcion')->nullable();
            $table->boolean('es_sistema')->default(false);
            $table->integer('nivel_jerarquico')->default(0);
            $table->timestamps();

            $table->index('slug');
            $table->index('nivel_jerarquico');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
