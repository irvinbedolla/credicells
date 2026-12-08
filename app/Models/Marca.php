<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Marca extends Model
{
    use HasFactory;

    protected $fillable = ['nombre'];

    // Relación con Inventario
    public function inventarios()
    {
        return $this->hasMany(Inventario::class, 'marca', 'nombre'); 
        // O si usas marca_id: return $this->hasMany(Inventario::class, 'marca_id');
    }
}