@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-success text-white text-center">
            <h4 class="mb-0">Listado de Servicios</h4>
        </div>
        <div class="card-body p-4">
            <a class="btn btn-success px-4 mb-4" href="{{ route('servicios.create') }}">Nuevo Servicio</a>
            <table class="table table-hover text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Categoría</th>
                        <th>Venta</th>
                        <th>Monto</th>
                        <th>Comisión</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($servicios as $s)
                        <tr>
                            <td>{{ $s->id_servicio }}</td>
                            <td>{{ $s->id_categoria_servicio }}</td>
                            <td>{{ $s->id_venta }}</td>
                            <td class="fw-bold text-success">${{ number_format($s->monto, 2) }}</td>
                            <td>${{ number_format($s->comision, 2) }}</td>
                            <td>
                                <a class="btn btn-warning btn-sm" href="{{ route('servicios.edit', $s->id_servicio) }}">Editar</a>
                                <form action="{{ route('servicios.destroy', $s->id_servicio) }}" method="post" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">Borrar</button>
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