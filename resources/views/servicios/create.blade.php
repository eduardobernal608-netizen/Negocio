@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="card shadow col-md-6 offset-md-3">
        <div class="card-header bg-success text-white text-center">
            <h4>Registrar Nuevo Servicio</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('servicios.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="fw-bold">ID Categoría:</label>
                    <input type="number" name="id_categoria_servicio" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">ID Venta Asociada:</label>
                    <input type="number" name="id_venta" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Monto ($):</label>
                    <input type="number" step="0.01" name="monto" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Comisión ($):</label>
                    <input type="number" step="0.01" name="comision" class="form-control">
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success text-white">Guardar Servicio</button>
                    <a href="{{ route('servicios.index') }}" class="btn btn-light border">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection