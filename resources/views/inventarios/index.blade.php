@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-secondary text-white text-center">
            <h4 class="mb-0">Control de Inventarios</h4>
        </div>

        <div class="card-body p-4">
            <a class="btn btn-secondary px-4 mb-4" href="{{ route('inventarios.create') }}">
                <i class="fas fa-plus"></i> Registrar Entrada
            </a>

            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Producto</th>
                            <th>Precio Compra</th>
                            <th>Stock</th>
                            <th>Fecha Entrada</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($inventarios as $i)
                            <tr>
                                <td class="fw-bold">{{ $i->id_inventario }}</td>
                                {{-- Usamos la relación 'producto' para traer el nombre --}}
                                <td>{{ $i->producto->nombre ?? 'Producto no encontrado' }}</td>
                                <td class="text-success fw-bold">
                                    ${{ number_format($i->precio_compra, 2) }}
                                </td>
                                <td>
                                    @if($i->cantidad <= 5)
                                        <span class="badge bg-danger fs-6">{{ $i->cantidad }} pzas</span>
                                    @else
                                        <span class="badge bg-success fs-6">{{ $i->cantidad }} pzas</span>
                                    @endif
                                </td>
                                <td>{{ date('d/m/Y', strtotime($i->fecha)) }}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a class="btn btn-warning btn-sm px-3" href="{{ route('inventarios.edit', $i->id_inventario) }}">
                                            Editar
                                        </a>

                                        <form action="{{ route('inventarios.destroy', $i->id_inventario) }}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm px-3" onclick="return confirm('¿Eliminar este registro de inventario?')">
                                                Borrar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($inventarios->isEmpty())
                <div class="alert alert-info text-center mt-3">
                    No hay registros en el inventario. ¡Agrega el primero!
                </div>
            @endif
        </div>
    </div>
</div>
@endsection