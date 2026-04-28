<?php
namespace App\Http\Controllers;
use App\Models\Calidad;
use Illuminate\Http\Request;

class CalidadController extends Controller {
    public function index() {
        $datos = Calidad::all();
        return view('calidades.index', compact('datos'));
    }
    public function create() {
        return view('calidades.create');
    }
    public function store(Request $request) {
        Calidad::create($request->all());
        return redirect()->route('calidades.index');
    }
    public function edit($id) {
        $dato = Calidad::findOrFail($id);
        return view('calidades.edit', compact('dato'));
    }
    public function update(Request $request, $id) {
        Calidad::findOrFail($id)->update($request->all());
        return redirect()->route('calidades.index');
    }
    public function destroy($id) {
        Calidad::destroy($id);
        return redirect()->route('calidades.index');
    }
}