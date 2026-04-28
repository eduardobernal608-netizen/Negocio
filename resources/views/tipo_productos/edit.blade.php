@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="card shadow col-md-6 offset-md-3">
        <div class="card-header bg-warning text-dark text-center">
            <h4 class="mb-0">Editar Tipo de Producto</h4>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('tipo_productos.update', $dato->id_tipo_producto) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="fw-bold mb-2">Descripción del Tipo:</label>
                    <input type="text" name="nombre" class="form-control" value="{{ $dato->nombre }}" required>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-warning fw-bold py-2">Actualizar Tipo</button>
                    <a href="{{ route('tipo_productos.index') }}" class="btn btn-light border py-2">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection