@extends('layouts.app')
@section('title', 'Detalle Factura')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Factura #{{ $factura->id }}</h1></div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('facturas.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @include('layouts.partial.msg')

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Información General</h3>
                    <div class="card-tools">
                        <span class="badge badge-{{ $factura->estado == 'pagada' ? 'success' : 'warning' }} badge-lg">
                            {{ strtoupper($factura->estado) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Cliente:</strong> {{ $factura->cliente->nombre ?? 'N/A' }}<br>
                            <strong>Documento:</strong> {{ $factura->cliente->documento ?? '' }}<br>
                            <strong>Teléfono:</strong> {{ $factura->cliente->telefono ?? '' }}
                        </div>
                        <div class="col-md-6">
                            <strong>Fecha:</strong> {{ $factura->fecha }}<br>
                            <strong>Tipo Pago:</strong> {{ ucfirst($factura->tipopago) }}<br>
                            <strong>Registrado por:</strong> {{ $factura->registrado_por }}
                        </div>
                    </div>

                    <hr>
                    <h5>Productos</h5>
                    <table class="table table-bordered">
                        <thead class="thead-dark">
                            <tr>
                                <th>Producto</th>
                                <th>Precio Unit.</th>
                                <th>Cantidad</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($factura->detallefacturas as $d)
                            <tr>
                                <td>{{ $d->producto->nombre ?? 'N/A' }}</td>
                                <td>${{ number_format($d->producto->precio_venta ?? 0, 2) }}</td>
                                <td>{{ $d->cantidad }}</td>
                                <td>${{ number_format($d->subtotal, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-right"><strong>TOTAL:</strong></td>
                                <td><strong>${{ number_format($factura->total, 2) }}</strong></td>
                            </tr>
                            @if($factura->saldopendiente > 0)
                            <tr class="table-warning">
                                <td colspan="3" class="text-right"><strong>SALDO PENDIENTE:</strong></td>
                                <td><strong>${{ number_format($factura->saldopendiente, 2) }}</strong></td>
                            </tr>
                            @endif
                        </tfoot>
                    </table>

                    @if($factura->pagos->count() > 0)
                    <hr>
                    <h5>Pagos Registrados</h5>
                    <table class="table table-bordered">
                        <thead>
                            <tr><th>Fecha</th><th>Método</th><th>Monto</th></tr>
                        </thead>
                        <tbody>
                            @foreach($factura->pagos as $pago)
                            <tr>
                                <td>{{ $pago->fecha_pago }}</td>
                                <td>{{ $pago->metodopago->tipo ?? 'N/A' }}</td>
                                <td>${{ number_format($pago->monto, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>
@endsection