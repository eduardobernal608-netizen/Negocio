@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-dark text-white text-center">
            <h4 class="mb-0">Productos por Venta (Detalles)</h4>
        </div>
        <div class="card-body p-4">
            <a class="btn btn-dark px-4 mb-4" href="{{ route('detalle_ventas.create') }}">Asignar Producto a Venta</a>
            <table class="table table-hover text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID Detalle</th>
                        <th>ID Venta</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($detalles as $d)
                        <tr>
                            <td>{{ $d->id_detalle_venta }}</td>
                            <td class="fw-bold">#{{ $d->id_venta }}</td>
                            <td>{{ $d->producto->nombre ?? 'N/A' }}</td>
                            <td>{{ $d->cantidad }} piezas</td>
                            <td>
                                <form action="{{ route('detalle_ventas.destroy', $d->id_detalle_venta) }}" method="post">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('¿Quitar producto de la venta?')">Eliminar</button>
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