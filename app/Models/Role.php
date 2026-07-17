<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';

    protected $fillable = [
        'nombre',
        'slug',
        'descripcion',
        'es_sistema',
        'nivel_jerarquico',
    ];

    protected $casts = [
        'es_sistema' => 'boolean',
    ];

    /**
     * Relación con usuarios
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'usuario_roles', 'rol_id', 'user_id')
            ->withPivot('activo', 'fecha_expiracion', 'asignado_por')
            ->withTimestamps();
    }

    /**
     * Relación con permisos
     */
    public function permisos()
    {
        return $this->belongsToMany(Permiso::class, 'rol_permisos', 'rol_id', 'permiso_id');
    }
}
