@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-success text-white text-center">
            <h4 class="mb-0">Lista de Marcas</h4>
        </div>

        <div class="card-body p-4">
            <a class="btn btn-success px-4 mb-4" href="{{ route('marcas.create') }}">
                Registrar Marca
            </a>

            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID Marca</th>
                            <th>Nombre de la Marca</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($marcas as $marca)
                            <tr>
                                <td class="fw-bold">{{ $marca->id_marca }}</td>
                                <td>{{ $marca->nombre }}</td>
                                <td>
                                    <a class="btn btn-warning px-4" href="{{ route('marcas.edit', $marca->id_marca) }}">
                                        Editar
                                    </a>

                                    <form action="{{ route('marcas.destroy', $marca->id_marca) }}" method="post" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger px-4" onclick="return confirm('¿Eliminar marca?')">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection