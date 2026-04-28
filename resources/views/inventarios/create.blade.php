@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="card shadow col-md-6 offset-md-3">
        <div class="card-header bg-secondary text-white text-center">
            <h4>Entrada de Inventario</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('inventarios.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label class="fw-bold">Producto:</label>
                    <select name="id_crea_producto" class="form-select" required>
                        <option value="">-- Seleccione --</option>
                        @foreach($productos as $p)
                            {{-- CAMBIO AQUÍ: id_producto por id_crea_producto --}}
                            <option value="{{ $p->id_crea_producto }}">{{ $p->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Precio de Compra ($):</label>
                    <input type="number" step="0.01" name="precio_compra" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Cantidad:</label>
                    <input type="number" name="cantidad" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Fecha de Entrada:</label>
                    <input type="date" name="fecha" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-secondary text-white">Registrar Entrada</button>
                    <a href="{{ route('inventarios.index') }}" class="btn btn-light border">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection