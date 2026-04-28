@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-info text-white text-center">
            <h4 class="mb-0">Registro de Ventas</h4>
        </div>
        <div class="card-body p-4">
            <a class="btn btn-info text-white px-4 mb-4" href="{{ route('ventas.create') }}">
                Nueva Venta
            </a>
            <div class="table-responsive">
                <table class="table table-hover text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID Venta</th>
                            <th>Fecha</th>
                            <th>Total ($)</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ventas as $venta)
                            <tr>
                                <td>{{ $venta->id_venta }}</td>
                                <td>{{ $venta->fecha }}</td>
                                <td class="fw-bold text-success">${{ number_format($venta->total, 2) }}</td>
                                <td>
                                    <a class="btn btn-warning btn-sm" href="{{ route('ventas.edit', $venta->id_venta) }}">Editar</a>
                                    <form action="{{ route('ventas.destroy', $venta->id_venta) }}" method="post" style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('¿Borrar registro?')">Eliminar</button>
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