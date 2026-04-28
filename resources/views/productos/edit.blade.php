@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="card shadow col-md-6 offset-md-3">
        <div class="card-header bg-warning text-dark">
            <h4>Editar Producto</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('productos.update', $producto->id_producto) }}" method="POST">
                @csrf
                @method('PUT') {{-- Esto es obligatorio para actualizar en Laravel --}}
                
                <div class="mb-3">
                    <label>Nombre del Producto:</label>
                    <input type="text" name="nombre" class="form-control" value="{{ $producto->nombre }}" required>
                </div>
                
                <button type="submit" class="btn btn-warning">Actualizar Cambios</button>
                <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection