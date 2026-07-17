<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use SoftDeletes, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sucursal_id',
        'name',
        'email',
        'password',
        'avatar',
        'avatar_tipo',
        'avatar_tamano',
        'telefono',
        'puesto',
        'ultimo_acceso',
        'activo',
        'creado_por',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'avatar', // Ocultar datos binarios en JSON
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'ultimo_acceso' => 'datetime',
        'es_central' => 'boolean',
        'activo' => 'boolean',
    ];

    /**
     * Relación con la sucursal
     */
    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }

    /**
     * Relación con roles (muchos a muchos)
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'usuario_roles', 'user_id', 'rol_id')
            ->wherePivot('activo', true)
            ->withPivot('activo', 'fecha_expiracion', 'asignado_por')
            ->withTimestamps();
    }

    /**
     * Relación: quién creó este usuario
     */
    public function creador()
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    /**
     * Relación: usuarios que este admin ha creado
     */
    public function usuariosCreados()
    {
        return $this->hasMany(User::class, 'creado_por');
    }

    /**
     * Verificar si el usuario tiene un permiso específico
     */
    public function hasPermission(string $permissionSlug): bool
    {
        return $this->roles()
            ->whereHas('permisos', function ($query) use ($permissionSlug) {
                $query->where('slug', $permissionSlug);
            })->exists();
    }

    /**
     * Verificar si el usuario tiene un rol específico
     */
    public function hasRole(string $roleSlug): bool
    {
        return $this->roles()->where('slug', $roleSlug)->exists();
    }

    /**
     * Verificar si el usuario es Super Admin
     */
    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super_admin');
    }

    /**
     * Verificar si el usuario es Admin General
     */
    public function isAdminGeneral(): bool
    {
        return $this->hasRole('admin_general');
    }

    /**
     * Obtener avatar en base64 para mostrar en HTML
     */
    public function getAvatarBase64Attribute(): ?string
    {
        if (!$this->avatar) {
            return null;
        }

        return 'data:' . $this->avatar_tipo . ';base64,' . base64_encode($this->avatar);
    }

    /**
     * Obtener las iniciales del usuario
     */
    public function getInicialesAttribute(): string
    {
        $palabras = explode(' ', $this->name);
        $iniciales = '';

        foreach ($palabras as $palabra) {
            if (!empty($palabra)) {
                $iniciales .= strtoupper(substr($palabra, 0, 1));
            }
        }

        return substr($iniciales, 0, 2);
    }
}
