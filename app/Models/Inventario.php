<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{
    use HasFactory;

    protected $table = 'inventarios';

    protected $fillable = [
        'imei',
        'marca',
        'modelo',
        'color',
        'almacenamiento',
        'ram',
        'detalles_fisicos',
        'precio_compra',
        'precio_venta',
        'precio_contado',
        'precio_credito',
        'numero_factura',
        'estatus',
        'fecha_estatus',
        'tipo_venta',
        'vendedor_nombre',
        'cliente_nombre',
        'cliente_telefono',
        'cliente_direccion',
        'cliente_ine_texto',
        'identificacion_path',
        'foto_path',
        'motivo_eliminacion',
        'local_id',
        'proveedor_id',
        'almacen',
        'comision_tienda',
    ];

    protected $casts = [
        'fecha_estatus' => 'datetime',
        'precio_compra' => 'float',
        'precio_venta'  => 'float',
        'precio_contado' => 'float',
        'precio_credito' => 'float',
    ];

    // Incluir el atributo foto_principal automáticamente en la serialización si es necesario
    protected $appends = ['foto_principal'];

    /*
    |--------------------------------------------------------------------------
    | RELACIONES
    |--------------------------------------------------------------------------
    */

    /**
     * Galería de múltiples imágenes asociadas al equipo.
     * Ordenadas por fecha de creación descendente (la última subida primero).
     */
    public function imagenes()
    {
        return $this->hasMany(InventarioImagen::class, 'inventario_id')->orderBy('created_at', 'desc');
    }

    /**
     * Relación con el Crédito Credicells (Un inventario tiene un crédito asignado)
     */
    public function credito()
    {
        return $this->hasOne(Credito::class, 'inventario_id');
    }
    
    /**
     * Relación con la sucursal o local asignado.
     */
    public function local()
    {
        return $this->belongsTo(Local::class, 'local_id');
    }

    /**
     * Relación con el proveedor de adquisición.
     */
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS (Atributos Dinámicos)
    |--------------------------------------------------------------------------
    */

    public function getFotoPrincipalAttribute()
    {
        try {
            if ($this->relationLoaded('imagenes') && $this->imagenes && $this->imagenes->isNotEmpty()) {
                return url('storage/' . $this->imagenes->first()->foto_path);
            }

            if ($this->imagenes()->exists()) {
                $ultimaFoto = $this->imagenes()->first();
                if ($ultimaFoto) {
                    return url('storage/' . $ultimaFoto->foto_path);
                }
            }
        } catch (\Throwable $e) {
            // Fallback en caso de excepción
        }

        return $this->foto_path ? url('storage/' . $this->foto_path) : url('assets/img/no-image.png');
    }
}