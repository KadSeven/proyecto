@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Papelera de Métodos de Pago</h3>
                    <div class="card-tools">
                        <a href="{{ route('metodo_pagos.index') }}" class="btn btn-primary btn-sm">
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
                                <th>Tipo</th>
                                <th>Estado</th>
                                <th>Registrado por</th>
                                <th>Eliminado el</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($metodo_pagos as $metodo)
                            <tr>
                                <td>{{ $metodo->id }}</td>
                                <td>{{ $metodo->tipo }}</td>
                                <td>{{ $metodo->estado }}</td>
                                <td>{{ $metodo->registrado_por }}</td>
                                <td>{{ $metodo->deleted_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <form action="{{ route('metodo_pagos.restaurar', $metodo->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="fas fa-undo"></i> Restaurar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">No hay métodos de pago en la papelera.</td>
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