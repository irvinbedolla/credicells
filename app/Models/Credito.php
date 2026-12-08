<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Credito extends Model
{
    use HasFactory;

    protected $table = 'creditos';

    protected $fillable = [
        'inventario_id',
        'cliente_nombre',
        'cliente_telefono',
        'dia_pago',
        'total_credito',
        'enganche_inicial',
        'numero_semanas',
        'monto_semanal',
        'saldo_pendiente',
        'estatus',
    ];

    // Relación con el teléfono en inventario
    public function inventario()
    {
        return $this->belongsTo(Inventario::class, 'inventario_id');
    }

    // Relación con los N pagos semanales
    public function pagos()
    {
        return $this->hasMany(CreditoPago::class, 'credito_id')->orderBy('numero_pago', 'asc');
    }
}