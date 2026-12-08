<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventarioImagen extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla en la base de datos MySQL.
     *
     * @var string
     */
    protected $table = 'inventario_imagenes';

    /**
     * Campos que se pueden asignar masivamente al crear/guardar.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'inventario_id',
        'foto_path',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONES
    |--------------------------------------------------------------------------
    */

    /**
     * Obtiene el equipo de inventario al que pertenece la fotografía.
     */
    public function inventario()
    {
        return $this->belongsTo(Inventario::class, 'inventario_id');
    }
}