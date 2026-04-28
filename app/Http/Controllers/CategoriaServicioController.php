<?php

namespace App\Http\Controllers;

use App\Models\CategoriaServicio;
use Illuminate\Http\Request;

class CategoriaServicioController extends Controller
{
    public function index()
    {
        $datos = CategoriaServicio::all();
        return view('categoria_servicios.index', compact('datos'));
    }

    public function create()
    {
        return view('categoria_servicios.create');
    }

    public function store(Request $request)
    {
        CategoriaServicio::create($request->all());
        return redirect()->route('categoria_servicios.index');
    }

    public function edit($id)
    {
        $dato = CategoriaServicio::findOrFail($id);
        return view('categoria_servicios.edit', compact('dato'));
    }

    public function update(Request $request, $id)
    {
        $categoria = CategoriaServicio::findOrFail($id);
        $categoria->update($request->all());
        return redirect()->route('categoria_servicios.index');
    }

    public function destroy($id)
    {
        CategoriaServicio::destroy($id);
        return redirect()->route('categoria_servicios.index');
    }
}