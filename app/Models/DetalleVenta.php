<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleVenta extends Model
{
    protected $table = "detalle_ventas";
    protected $primaryKey = 'id_detalle_venta';
    protected $fillable = ["id_venta", "id_crea_producto", "cantidad"];
    public $timestamps = false;

    // Para ver qué producto se vendió
    public function producto() {
        return $this->belongsTo(Producto::class, 'id_crea_producto', 'id_crea_producto');
    }
}