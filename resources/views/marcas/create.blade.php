@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-success text-white text-center">
                    <h4 class="mb-0">Registrar Nueva Marca</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('marcas.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="id_marca" class="form-label fw-bold">ID Marca (Manual):</label>
                            <input type="number" name="id_marca" class="form-control" placeholder="Ej: 101" required>
                        </div>

                        <div class="mb-3">
                            <label for="nombre" class="form-label fw-bold">Nombre de la Marca:</label>
                            <input type="text" name="nombre" class="form-control" placeholder="Ej: Samsung" required>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success">Guardar Marca</button>
                            <a href="{{ route('marcas.index') }}" class="btn btn-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection