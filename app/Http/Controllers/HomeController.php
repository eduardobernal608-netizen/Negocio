<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
{
    
    $ventasHoy = \App\Models\Venta::whereDate('created_at', \Carbon\Carbon::today())->count();
    $dineroHoy = \App\Models\Venta::whereDate('created_at', \Carbon\Carbon::today())->sum('total');

    
    return view('home', compact('ventasHoy', 'dineroHoy'));
}
}