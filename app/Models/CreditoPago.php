<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditoPago extends Model
{
    use HasFactory;

    protected $table = 'credito_pagos';

    protected $fillable = [
        'credito_id',
        'numero_pago',
        'fecha_programada',
        'monto_programado',
        'monto_pagado',
        'fecha_pago_real',
        'saldo_restante',
        'observaciones',
        'estatus',
    ];

    // Relación inversa con el encabezado del crédito
    public function credito()
    {
        return $this->belongsTo(Credito::class, 'credito_id');
    }
}