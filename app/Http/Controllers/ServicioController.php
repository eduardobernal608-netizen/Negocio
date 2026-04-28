<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    // Mostrar la lista de servicios
    public function index()
    {
        $servicios = Servicio::all();
        return view('servicios.index', compact('servicios'));
    }

    // Mostrar formulario para crear
    public function create()
    {
        return view('servicios.create');
    }

    // Guardar el nuevo servicio en la BD
    public function store(Request $request)
    {
        // Validamos que los datos lleguen correctamente
        $request->validate([
            'id_categoria_servicio' => 'required|integer',
            'id_venta' => 'required|integer',
            'monto' => 'required|numeric',
            'comision' => 'nullable|numeric',
        ]);

        Servicio::create($request->all());

        return redirect()->route('servicios.index')->with('success', 'Servicio registrado correctamente');
    }

    // Mostrar formulario para editar
    public function edit(Servicio $servicio)
    {
        // Laravel busca automáticamente el servicio por su ID_SERVICIO
        return view('servicios.edit', compact('servicio'));
    }

    // Actualizar los datos en la BD
    public function update(Request $request, Servicio $servicio)
    {
        $request->validate([
            'id_categoria_servicio' => 'required|integer',
            'id_venta' => 'required|integer',
            'monto' => 'required|numeric',
            'comision' => 'nullable|numeric',
        ]);

        $servicio->update($request->all());

        return redirect()->route('servicios.index')->with('success', 'Servicio actualizado');
    }

    // Eliminar el servicio
    public function destroy(Servicio $servicio)
    {
        $servicio->delete();
        return redirect()->route('servicios.index')->with('success', 'Servicio eliminado');
    }
}