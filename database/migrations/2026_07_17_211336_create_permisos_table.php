<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permisos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->unique();
            $table->string('slug', 100)->unique();
            $table->string('modulo', 50);
            $table->text('descripcion')->nullable();
            $table->timestamps();

            $table->index('modulo');
            $table->index('slug');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permisos');
    }
};
