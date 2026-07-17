<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permiso;

class PermisosSeeder extends Seeder
{
    public function run(): void
    {
        $permisos = [

            [
                'nombre' => 'Ver Dashboard',
                'slug' => 'ver_dashboard',
                'modulo' => 'dashboard',
                'descripcion' => 'Acceso al panel principal',
            ],

            [
                'nombre' => 'Ver Estadísticas',
                'slug' => 'ver_estadisticas',
                'modulo' => 'dashboard',
                'descripcion' => 'Ver gráficos y reportes',
            ],

            [
                'nombre' => 'Gestionar Usuarios',
                'slug' => 'gestionar_usuarios',
                'modulo' => 'usuarios',
                'descripcion' => 'Crear, editar y eliminar usuarios',
            ],

        ];

        foreach ($permisos as $permiso) {
            Permiso::create($permiso);
        }
    }
}
