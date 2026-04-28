@extends('layouts.template')
@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="card shadow col-md-6 offset-md-3">
        <div class="card-header bg-warning text-dark text-center"><h4>Editar Calidad</h4></div>
        <div class="card-body">
            <form action="{{ route('calidades.update', $dato->id_calidad) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="fw-bold">Nombre:</label>
                    <input type="text" name="nombre" class="form-control" value="{{ $dato->nombre }}" required>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-warning fw-bold">Actualizar Calidad</button>
                    <a href="{{ route('calidades.index') }}" class="btn btn-light border">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection