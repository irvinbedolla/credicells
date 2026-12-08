<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores';

    protected $fillable = [
        'nombre',
        'rfc',
        'telefono',
        'email',
        'direccion',
        'dias_credito',
        'observaciones'
    ];
}