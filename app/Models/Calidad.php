<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Calidad extends Model {
    protected $table = 'calidades';
    protected $primaryKey = 'id_calidad';
    public $timestamps = false;
    protected $fillable = ['nombre'];
}