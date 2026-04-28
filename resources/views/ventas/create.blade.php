@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="card shadow col-md-6 offset-md-3">
        <div class="card-header bg-info text-white text-center">
            <h4>Registrar Venta</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('ventas.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="fw-bold">Fecha:</label>
                    <input type="date" name="fecha" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Total de la Venta ($):</label>
                    <input type="number" step="0.01" name="total" class="form-control" placeholder="0.00" required>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-info text-white">Guardar Venta</button>
                    <a href="{{ route('ventas.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection