@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-dark text-white text-center">
            <h4 class="mb-0">Gestión de Calidades</h4>
        </div>
        <div class="card-body p-4">
            <a class="btn btn-dark px-4 mb-4" href="{{ route('calidades.create') }}">Nueva Calidad</a>
            <table class="table table-hover text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID Calidad</th>
                        <th>Nombre</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($datos as $d)
                        <tr>
                            <td>{{ $d->id_calidad }}</td>
                            <td class="fw-bold">{{ $d->nombre }}</td>
                            <td>
                                <form action="{{ route('calidades.destroy', $d->id_calidad) }}" method="post">
                                    <a href="{{ route('calidades.edit', $d->id_calidad) }}" class="btn btn-warning btn-sm">Editar</a>
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta calidad?')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection