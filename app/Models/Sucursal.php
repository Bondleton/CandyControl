<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sucursal extends Model
{
    use SoftDeletes;

    protected $table = 'sucursales';

    protected $fillable = [
        'nombre',
        'codigo',
        'direccion',
        'telefono',
        'email',
        'encargado',
        'es_central',
        'horario_apertura',
        'horario_cierre',
        'activo',
    ];

    protected $casts = [
        'es_central' => 'boolean',
        'activo' => 'boolean',
        'horario_apertura' => 'datetime:H:i',
        'horario_cierre' => 'datetime:H:i',
    ];

    /**
     * Relación con usuarios
     */
    public function usuarios()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Relación con productos en esta sucursal
     */
    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'productos_sucursales')
            ->withPivot('stock_actual', 'stock_minimo', 'stock_maximo', 'ubicacion_almacen')
            ->withTimestamps();
    }

    /**
     * Relación con ventas de esta sucursal
     */
    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }

    /**
     * Relación con movimientos de inventario
     */
    public function movimientosInventario()
    {
        return $this->hasMany(MovimientoInventario::class);
    }
}
