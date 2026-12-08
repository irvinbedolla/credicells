<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Local extends Model
{
    use HasFactory;

    // Indicamos el nombre exacto de la tabla en MySQL
    protected $table = 'locales';

    // Campos que se pueden llenar masivamente
    protected $fillable = [
        'nombre',
        'direccion',
        'telefono'
    ];

    /**
     * Relación: Un local tiene muchos equipos en inventario
     */
    public function inventarios(): HasMany
    {
        return $this->hasMany(Inventario::class, 'local_id');
    }
}