@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-warning text-dark text-center">
                    <h4 class="mb-0">Editar Marca</h4>
                </div>
                <div class="card-body p-4">
                    {{-- Usamos el ID de la marca para la ruta --}}
                    <form action="{{ route('marcas.update', $marca->id_marca) }}" method="POST">
                        @csrf
                        @method('PUT') {{-- Importante: Para editar se usa PUT o PATCH --}}

                        <div class="mb-3">
                            <label class="form-label fw-bold">ID Marca:</label>
                            <input type="text" class="form-control bg-light" value="{{ $marca->id_marca }}" readonly disabled>
                            <small class="text-muted">El ID no se puede modificar.</small>
                        </div>

                        <div class="mb-3">
                            <label for="nombre" class="form-label fw-bold">Nombre de la Marca:</label>
                            <input type="text" name="nombre" class="form-control" value="{{ $marca->nombre }}" required>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning fw-bold">Actualizar Cambios</button>
                            <a href="{{ route('marcas.index') }}" class="btn btn-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection