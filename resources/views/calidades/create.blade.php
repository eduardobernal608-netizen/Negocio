@extends('layouts.template')
@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="card shadow col-md-6 offset-md-3">
        <div class="card-header bg-secondary text-white text-center"><h4>Nueva Calidad</h4></div>
        <div class="card-body">
            <form action="{{ route('calidades.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="fw-bold">Nombre de la Calidad:</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-secondary text-white">Registrar Calidad</button>
                    <a href="{{ route('calidades.index') }}" class="btn btn-light border">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection