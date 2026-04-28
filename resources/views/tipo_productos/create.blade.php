@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="card shadow col-md-6 offset-md-3">
        <div class="card-header bg-secondary text-white text-center">
            <h4 class="mb-0">Nuevo Tipo de Producto</h4>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('tipo_productos.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="fw-bold mb-2">Descripción del Tipo:</label>
                    <input type="text" name="nombre" class="form-control" placeholder="Ej: Abarrotes, Electrónica" required>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-secondary text-white py-2">Registrar Tipo</button>
                    <a href="{{ route('tipo_productos.index') }}" class="btn btn-light border py-2">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection