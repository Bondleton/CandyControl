<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuario_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('rol_id')->constrained('roles')->onDelete('cascade');
            $table->foreignId('asignado_por')->nullable()->constrained('users')->onDelete('set null');
            $table->date('fecha_expiracion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->unique(['user_id', 'rol_id'], 'uk_usuario_rol');
            $table->index('user_id');
            $table->index('rol_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuario_roles');
    }
};
