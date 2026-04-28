<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    protected $table = "servicios";
    protected $primaryKey = 'id_servicio';
    // Estas son tus columnas reales:
    protected $fillable = ["id_categoria_servicio", "id_venta", "monto", "comision"];
    public $timestamps = false;
}