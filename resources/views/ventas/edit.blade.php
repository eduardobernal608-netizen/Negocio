@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-warning text-dark text-center">
                    <h4 class="mb-0">Editar Registro de Venta</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('ventas.update', $venta->id_venta) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-bold">ID Venta:</label>
                            <input type="text" class="form-control bg-light" value="{{ $venta->id_venta }}" readonly disabled>
                        </div>

                        <div class="mb-3">
                            <label for="fecha" class="form-label fw-bold">Fecha de Venta:</label>
                            <input type="date" name="fecha" class="form-control" value="{{ $venta->fecha }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="total" class="form-label fw-bold">Total ($):</label>
                            <input type="number" step="0.01" name="total" class="form-control" value="{{ $venta->total }}" required>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning fw-bold">Actualizar Venta</button>
                            <a href="{{ route('ventas.index') }}" class="btn btn-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection