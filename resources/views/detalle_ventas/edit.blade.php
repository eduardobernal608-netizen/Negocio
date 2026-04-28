@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="card shadow col-md-6 offset-md-3">
        <div class="card-header bg-warning text-dark text-center">
            <h4>Editar Detalle de Venta</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('detalle_ventas.update', $detalleVenta->id_detalle_venta) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="fw-bold">Venta:</label>
                    <select name="id_venta" class="form-select" required>
                        @foreach($ventas as $v)
                            <option value="{{ $v->id_venta }}" 
                                {{ $detalleVenta->id_venta == $v->id_venta ? 'selected' : '' }}>
                                Venta #{{ $v->id_venta }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Producto:</label>
                    <select name="id_crea_producto" class="form-select" required>
                        @foreach($productos as $p)
                            <option value="{{ $p->id_crea_producto }}" 
                                {{ $detalleVenta->id_crea_producto == $p->id_crea_producto ? 'selected' : '' }}>
                                {{ $p->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Cantidad:</label>
                    <input type="number" name="cantidad" class="form-control" value="{{ $detalleVenta->cantidad }}" required>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-warning fw-bold">Actualizar Detalle</button>
                    <a href="{{ route('detalle_ventas.index') }}" class="btn btn-light border">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection