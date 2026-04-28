@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="card shadow">
        <div class="card-header bg-dark text-white text-center">
            <h4>Inventario de Productos</h4>
        </div>
        <div class="card-body">
            <a href="{{ route('productos.create') }}" class="btn btn-success mb-3">
                <i class="fas fa-plus"></i> Registrar Nuevo
            </a>
            
            <div class="table-responsive">
                <table class="table table-hover table-bordered text-center align-middle">
                    <thead class="table-secondary">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($productos as $p)
                        <tr>
                            <td class="fw-bold">{{ $p->id_producto }}</td>
                            <td>{{ $p->nombre }}</td>
                            <td>
                                {{-- Contenedor para alinear los botones --}}
                                <div class="d-flex justify-content-center gap-2">
                                    
                                    {{-- Botón Editar --}}
                                    <a href="{{ route('productos.edit', $p->id_producto) }}" class="btn btn-warning btn-sm">
                                        Editar
                                    </a>

                                    {{-- Botón Eliminar --}}
                                    <form action="{{ route('productos.destroy', $p->id_producto) }}" method="POST">
                                        @csrf 
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de borrar este producto?')">
                                            Eliminar
                                        </button>
                                    </form>

                                </div>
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