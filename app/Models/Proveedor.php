<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedors';

    protected $fillable = [
        'nombre',
        'nit',
        'telefono',
        'correo',
        'direccion'
    ];

    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
}