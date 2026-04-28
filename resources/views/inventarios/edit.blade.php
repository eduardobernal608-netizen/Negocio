@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="card shadow col-md-6 offset-md-3">
        <div class="card-header bg-warning text-center">
            <h4>Editar Registro de Inventario</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('inventarios.update', $inventario->id_inventario) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="fw-bold">Producto:</label>
                    <select name="id_crea_producto" class="form-select" required>
                        @foreach($productos as $p)
                            <option value="{{ $p->id_producto }}" 
                                {{ $inventario->id_crea_producto == $p->id_producto ? 'selected' : '' }}>
                                {{ $p->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Precio de Compra ($):</label>
                    <input type="number" step="0.01" name="precio_compra" class="form-control" value="{{ $inventario->precio_compra }}" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Cantidad:</label>
                    <input type="number" name="cantidad" class="form-control" value="{{ $inventario->cantidad }}" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Fecha:</label>
                    <input type="date" name="fecha" class="form-control" value="{{ $inventario->fecha }}" required>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-warning">Actualizar Inventario</button>
                    <a href="{{ route('inventarios.index') }}" class="btn btn-light border">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection