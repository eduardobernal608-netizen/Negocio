<?php

namespace App\Http\Controllers;

use App\Models\TipoProducto;
use Illuminate\Http\Request;

class TipoProductoController extends Controller
{
    public function index()
    {
        $datos = TipoProducto::all();
        return view('tipo_productos.index', compact('datos'));
    }

    public function create()
    {
        return view('tipo_productos.create');
    }

    public function store(Request $request)
    {
        TipoProducto::create($request->all());
        return redirect()->route('tipo_productos.index');
    }

    public function edit($id)
    {
        $dato = TipoProducto::findOrFail($id);
        return view('tipo_productos.edit', compact('dato'));
    }

    public function update(Request $request, $id)
    {
        $tipo = TipoProducto::findOrFail($id);
        $tipo->update($request->all());
        return redirect()->route('tipo_productos.index');
    }

    public function destroy($id)
    {
        TipoProducto::destroy($id);
        return redirect()->route('tipo_productos.index');
    }
}