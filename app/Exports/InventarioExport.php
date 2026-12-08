<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InventarioExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;
    protected $tipoReporte;
    protected $mostrarPrecio;

    public function __construct($data, $tipoReporte = 'inventario', $mostrarPrecio = true)
    {
        $this->data = $data;
        $this->tipoReporte = $tipoReporte;
        $this->mostrarPrecio = $mostrarPrecio;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        $headers = [
            'IMEI',
            'Marca',
            'Modelo',
            'Sucursal',
            'Estatus',
            'Tipo Venta',
            'Vendedor',
            'Cliente',
        ];

        if ($this->mostrarPrecio) {
            $headers[] = 'Precio Venta';
        }

        $headers[] = 'Fecha Movimiento';

        return $headers;
    }

    public function map($item): array
    {
        $row = [
            $item->imei,
            $item->marca,
            $item->modelo,
            $item->local->nombre ?? 'N/A',
            $item->estatus,
            $item->tipo_venta ?? 'N/A',
            $item->vendedor_nombre ?? 'No asignado',
            $item->cliente_nombre ?? 'N/A',
        ];

        if ($this->mostrarPrecio) {
            $row[] = '$' . number_format($item->precio_venta, 2);
        }

        $row[] = $item->fecha_estatus ? date('d/m/Y H:i', strtotime($item->fecha_estatus)) : 'N/A';

        return $row;
    }
}