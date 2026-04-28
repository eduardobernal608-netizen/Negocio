@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="card shadow col-md-6 offset-md-3 border-0">
        <div class="card-header bg-warning text-dark text-center">
            <h4 class="mb-0">Editar Servicio</h4>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('servicios.update', $servicio->id_servicio) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="fw-bold">ID Categoría:</label>
                    <input type="number" name="id_categoria_servicio" class="form-control" value="{{ $servicio->id_categoria_servicio }}" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">ID Venta:</label>
                    <input type="number" name="id_venta" class="form-control" value="{{ $servicio->id_venta }}" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Monto ($):</label>
                    <input type="number" step="0.01" name="monto" class="form-control" value="{{ $servicio->monto }}" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Comisión ($):</label>
                    <input type="number" step="0.01" name="comision" class="form-control" value="{{ $servicio->comision }}">
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-warning fw-bold">Actualizar Cambios</button>
                    <a href="{{ route('servicios.index') }}" class="btn btn-light border">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection