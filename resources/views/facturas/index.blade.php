@extends('layouts.app')
@section('title', 'Facturas')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Facturas</h1></div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('facturas.create') }}" class="btn btn-success">
                        <i class="fas fa-plus"></i> Nueva Factura
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @include('layouts.partial.msg')
            <div class="card">
                <div class="card-header"><h3 class="card-title">Historial de Ventas</h3></div>
                <div class="card-body">
                    <table id="tabla-facturas" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Fecha</th>
                                <th>Cliente</th>
                                <th>Total</th>
                                <th>Tipo Pago</th>
                                <th>Saldo Pendiente</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($facturas as $factura)
                            <tr>
                                <td>{{ $factura->id }}</td>
                                <td>{{ $factura->fecha }}</td>
                                <td>{{ $factura->cliente->nombre ?? 'N/A' }}</td>
                                <td>${{ number_format($factura->total, 2) }}</td>
                                <td><span class="badge badge-info">{{ $factura->tipopago }}</span></td>
                                <td>${{ number_format($factura->saldopendiente, 2) }}</td>
                                <td>
                                    <span class="badge badge-{{ $factura->estado == 'pagada' ? 'success' : 'warning' }}">
                                        {{ $factura->estado }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('facturas.show', $factura->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('js')
<script>
    $(function() { $("#tabla-facturas").DataTable({ "responsive": true, "order": [[0,"desc"]] }); });
</script>
@endpush