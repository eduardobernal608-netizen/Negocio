@extends('layouts.template')

@section('content')
<div class="container-fluid pt-5 mt-4" style="background-color: #f8f9fa; min-height: 100vh;">
    
    <div class="px-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Ventas</h2>
                <p class="text-muted mb-0">Resumen general de ventas registradas hoy</p>
            </div>
            <a href="{{ route('ventas.create') }}" class="btn btn-primary shadow-sm px-4" style="border-radius: 10px;">
                + Nueva Venta
            </a>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3" style="border-radius: 25px;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h4 class="fw-bold mb-1">Corte Diario</h4>
                                <span class="badge rounded-pill bg-primary-subtle text-primary px-3">Activo</span>
                            </div>
                            <span style="font-size: 2rem;">💰</span>
                        </div>
                        
                        <div class="row mt-4 pt-2">
                            <div class="col-6 border-end text-center">
                                <h2 class="fw-bold mb-0 text-primary">{{ $ventasHoy }}</h2>
                                <small class="text-muted fw-bold">Cantidad</small>
                            </div>
                            <div class="col-6 text-center">
                                <h2 class="fw-bold mb-0 text-success">${{ number_format($dineroHoy, 2) }}</h2>
                                <small class="text-muted fw-bold">Suma total</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection