@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="card shadow col-md-6 offset-md-3">
        <div class="card-header bg-dark text-white text-center">
            <h4>Agregar Producto a Venta</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('detalle_ventas.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="fw-bold">Venta:</label>
                    <select name="id_venta" class="form-select" required>
                        <option value="">-- Seleccione la Venta --</option>
                        @foreach($ventas as $v)
                            <option value="{{ $v->id_venta }}">Venta #{{ $v->id_venta }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Producto:</label>
                    <select name="id_crea_producto" class="form-select" required>
                        <option value="">-- Seleccione Producto --</option>
                        @foreach($productos as $p)
                            <option value="{{ $p->id_crea_producto }}">{{ $p->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Cantidad Vendida:</label>
                    <input type="number" name="cantidad" class="form-control" placeholder="0" required>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-dark">Registrar Detalle</button>
                    <a href="{{ route('detalle_ventas.index') }}" class="btn btn-light border">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection