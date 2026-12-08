<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class CredicellsVendedoresExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $creditos;
    protected $totales;
    protected $inicio;
    protected $fin;

    public function __construct($creditos, $totales, $inicio, $fin)
    {
        $this->creditos = $creditos;
        $this->totales  = $totales;
        $this->inicio   = $inicio;
        $this->fin      = $fin;
    }

    public function collection()
    {
        return $this->creditos;
    }

    public function headings(): array
    {
        return [
            'Fecha',
            'Sucursal',
            'Vendedor',
            'Cliente',
            'Equipo / Modelo',
            'IMEI / Serie',
            'Precio Compra',
            'Comisión Tienda',
            'Total Crédito',
            'Enganche',
            'Abonos Cobrados',
            'Saldo Pendiente',
            'Estatus'
        ];
    }

    public function map($credito): array
    {
        $abonos = $credito->pagos->filter(function ($pago) {
            return strtoupper(trim($pago->estatus)) === 'PAGADO';
        })->sum(function ($pago) {
            return $pago->monto_pagado > 0 ? $pago->monto_pagado : $pago->monto_programado;
        });

        return [
            $credito->created_at ? $credito->created_at->format('d/m/Y') : '',
            $credito->inventario->local->nombre ?? 'N/A',
            $credito->vendedor ?? ($credito->inventario->vendedor ?? 'N/A'),
            $credito->cliente_nombre ?? 'N/A', // Ajusta al nombre de tu columna de cliente
            trim(($credito->inventario->marca ?? '') . ' ' . ($credito->inventario->modelo ?? '')),
            $credito->inventario->imei ?? ($credito->inventario->serie ?? 'N/A'),
            $credito->inventario->precio_compra ?? 0,
            $credito->inventario->comision_tienda ?? 1200,
            $credito->total_credito ?? 0,
            $credito->enganche_inicial ?? 0,
            $abonos,
            $credito->saldo_pendiente ?? 0,
            $credito->estatus ?? ''
        ];
    }
}