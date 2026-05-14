@extends('layouts.app')
@section('title', 'Pagos')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Pagos</h1></div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('pagos.create') }}" class="btn btn-success">
                        <i class="fas fa-plus"></i> Registrar Pago
                    </a>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            @include('layouts.partial.msg')
            <div class="card">
                <div class="card-header"><h3 class="card-title">Historial de Pagos</h3></div>
                <div class="card-body">
                    <table id="tabla-pagos" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Factura</th>
                                <th>Cliente</th>
                                <th>Método</th>
                                <th>Monto</th>
                                <th>Fecha</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pagos as $pago)
                            <tr>
                                <td>{{ $pago->id }}</td>
                                <td>#{{ $pago->factura_id }}</td>
                                <td>{{ $pago->factura->cliente->nombre ?? 'N/A' }}</td>
                                <td>{{ $pago->metodopago->tipo ?? 'N/A' }}</td>
                                <td>${{ number_format($pago->monto, 2) }}</td>
                                <td>{{ $pago->fecha_pago }}</td>
                                <td>
                                    <a href="{{ route('pagos.show', $pago->id) }}" class="btn btn-sm btn-info">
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
    $(function() { $("#tabla-pagos").DataTable({ "responsive": true, "order": [[0,"desc"]] }); });
</script>
@endpush