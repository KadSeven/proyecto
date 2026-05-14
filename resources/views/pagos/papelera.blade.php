@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Papelera de Pagos</h3>
                    <div class="card-tools">
                        <a href="{{ route('pagos.index') }}" class="btn btn-primary btn-sm">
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
                                <th>Factura</th>
                                <th>Cliente</th>
                                <th>Monto</th>
                                <th>Fecha Pago</th>
                                <th>Método de Pago</th>
                                <th>Eliminado el</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pagos as $pago)
                            <tr>
                                <td>{{ $pago->id }}</td>
                                <td># {{ $pago->factura->id ?? 'N/A' }}</td>
                                <td>{{ $pago->factura->cliente->nombre ?? 'N/A' }}</td>
                                <td>{{ number_format($pago->monto, 2) }}</td>
                                <td>{{ $pago->fecha_pago }}</td>
                                <td>{{ $pago->metodoPago->tipo ?? 'N/A' }}</td>
                                <td>{{ $pago->deleted_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <form action="{{ route('pagos.restaurar', $pago->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="fas fa-undo"></i> Restaurar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">No hay pagos en la papelera.</td>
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