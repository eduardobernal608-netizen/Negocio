<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{
    protected $table = "inventarios";
    protected $primaryKey = 'id_inventario';
    
    protected $fillable = ["id_crea_producto", "precio_compra", "cantidad", "fecha"];
    public $timestamps = false;

    public function producto()
    {
        
        return $this->belongsTo(Producto::class, 'id_crea_producto', 'id_producto');
    }
}