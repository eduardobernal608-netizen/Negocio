<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = "ventas";
    protected $primaryKey = 'id_venta';
    protected $fillable = ["id_venta", "fecha", "total"];
    public $timestamps = false;
}