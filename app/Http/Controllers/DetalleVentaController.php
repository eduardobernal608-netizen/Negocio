<?php

namespace App\Http\Controllers;

use App\Models\DetalleVenta;
use App\Models\Venta;
use App\Models\Producto;
use Illuminate\Http\Request;

class DetalleVentaController extends Controller
{
    public function index() {
        $detalles = DetalleVenta::all();
        return view('detalle_ventas.index', compact('detalles'));
    }

    public function create() {
        $ventas = Venta::all();
        $productos = Producto::all();
        return view('detalle_ventas.create', compact('ventas', 'productos'));
    }

    public function store(Request $request) {
        DetalleVenta::create($request->all());
        return redirect()->route('detalle_ventas.index');
    }

    
    public function edit($id) {
        $detalle_venta = DetalleVenta::findOrFail($id);
        $ventas = Venta::all();
        $productos = Producto::all();
        
        // Pasamos 'detalle_venta' para que coincida con la vista
        return view('detalle_ventas.edit', compact('detalle_venta', 'ventas', 'productos'));
    }

    // FUNCIÓN UPDATE CORREGIDA
    public function update(Request $request, $id) {
        $detalle_venta = DetalleVenta::findOrFail($id);
        $detalle_venta->update($request->all());
        
        return redirect()->route('detalle_ventas.index');
    }

   
    public function destroy($id) {
        $detalle_venta = DetalleVenta::findOrFail($id);
        $detalle_venta->delete();
        return redirect()->route('detalle_ventas.index');
    }
}