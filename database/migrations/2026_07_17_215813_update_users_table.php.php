<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Primero crear sucursales si no existe
        if (!Schema::hasTable('sucursales')) {
            throw new \Exception('La tabla sucursales debe existir antes de modificar users');
        }

        Schema::table('users', function (Blueprint $table) {
            // Agregar nuevas columnas
            $table->foreignId('sucursal_id')->nullable()->after('id')->constrained('sucursales')->onDelete('set null');
            $table->binary('avatar')->nullable()->after('password');
            $table->string('avatar_tipo', 10)->nullable()->after('avatar');
            $table->integer('avatar_tamano')->nullable()->after('avatar_tipo');
            $table->string('telefono', 20)->nullable()->after('avatar_tamano');
            $table->string('puesto', 100)->nullable()->after('telefono');
            $table->timestamp('ultimo_acceso')->nullable()->after('puesto');
            $table->boolean('activo')->default(true)->after('ultimo_acceso');
            $table->foreignId('creado_por')->nullable()->after('activo')->constrained('users')->onDelete('set null');
            $table->softDeletes()->after('updated_at');

            // Índices
            $table->index('activo');
            $table->index('email');
            $table->index('creado_por');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['sucursal_id']);
            $table->dropForeign(['creado_por']);
            $table->dropColumn([
                'sucursal_id',
                'avatar',
                'avatar_tipo',
                'avatar_tamano',
                'telefono',
                'puesto',
                'ultimo_acceso',
                'activo',
                'creado_por',
                'deleted_at'
            ]);
        });
    }
};
