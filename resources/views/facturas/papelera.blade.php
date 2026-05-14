@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Papelera de Facturas</h3>
                    <div class="card-tools">
                        <a href="{{ route('facturas.index') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th>Tipo Pago</th>
                                <th>Saldo Pendiente</th>
                                <th>Estado</th>
                                <th>Eliminado el</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($facturas as $factura)
                            <tr>
                                <td>{{ $factura->id }}</td>
                                <td>{{ $factura->cliente->nombre ?? 'N/A' }}</td>
                                <td>{{ $factura->fecha }}</td>
                                <td>{{ number_format($factura->total, 2) }}</td>
                                <td>{{ $factura->tipopago }}</td>
                                <td>{{ number_format($factura->saldopendiente, 2) }}</td>
                                <td>{{ $factura->estado }}</td>
                                <td>{{ $factura->deleted_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <form action="{{ route('facturas.restaurar', $factura->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="fas fa-undo"></i> Restaurar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center">No hay facturas en la papelera.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection