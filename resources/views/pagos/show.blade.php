@extends('layouts.app')
@section('title', 'Detalle Pago')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Detalle del Pago #{{ $pago->id }}</h1></div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('pagos.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Factura</dt>
                        <dd class="col-sm-9">#{{ $pago->factura_id }}</dd>

                        <dt class="col-sm-3">Cliente</dt>
                        <dd class="col-sm-9">{{ $pago->factura->cliente->nombre ?? 'N/A' }}</dd>

                        <dt class="col-sm-3">Método de Pago</dt>
                        <dd class="col-sm-9">{{ $pago->metodopago->tipo ?? 'N/A' }}</dd>

                        <dt class="col-sm-3">Monto</dt>
                        <dd class="col-sm-9">${{ number_format($pago->monto, 2) }}</dd>

                        <dt class="col-sm-3">Fecha</dt>
                        <dd class="col-sm-9">{{ $pago->fecha_pago }}</dd>

                        <dt class="col-sm-3">Registrado por</dt>
                        <dd class="col-sm-9">{{ $pago->registrado_por }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection