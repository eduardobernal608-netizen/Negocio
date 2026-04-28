@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="card shadow col-md-6 offset-md-3">
        <div class="card-header bg-warning text-dark text-center">
            <h4 class="mb-0">Editar Categoría</h4>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('categoria_servicios.update', $dato->id_categoria_servicio) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-4">
                    <label class="fw-bold mb-2">Nombre:</label>
                    <input type="text" name="nombre" class="form-control" value="{{ $dato->nombre }}" required>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-warning fw-bold py-2">Actualizar Datos</button>
                    <a href="{{ route('categoria_servicios.index') }}" class="btn btn-light border py-2">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection