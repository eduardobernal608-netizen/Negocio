@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="card shadow col-md-6 offset-md-3">
        <div class="card-header bg-secondary text-white text-center">
            <h4 class="mb-0">Nueva Categoría de Servicio</h4>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('categoria_servicios.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="fw-bold mb-2">Nombre de la Categoría:</label>
                    <input type="text" name="nombre" class="form-control" placeholder="Ej: Mantenimiento" required>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-secondary text-white py-2">Registrar Categoría</button>
                    <a href="{{ route('categoria_servicios.index') }}" class="btn btn-light border py-2">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection