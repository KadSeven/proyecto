@extends('layouts.app')
@section('title', 'Métodos de Pago')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Métodos de Pago</h1></div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('metodo_pagos.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nuevo Método
                    </a>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            @include('layouts.partial.msg')
            <div class="card">
                <div class="card-header"><h3 class="card-title">Listado</h3></div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr><th>#</th><th>Tipo</th><th>Estado</th><th>Acciones</th></tr>
                        </thead>
                        <tbody>
                            @foreach($metodos as $m)
                            <tr>
                                <td>{{ $m->id }}</td>
                                <td>{{ $m->tipo }}</td>
                                <td>
                                    <span class="badge badge-{{ $m->estado == 'activo' ? 'success' : 'danger' }}">
                                        {{ $m->estado }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('metodo_pagos.edit', $m->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('metodo_pagos.destroy', $m->id) }}" method="POST" style="display:inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('¿Desactivar?')">
                                            <i class="fas fa-ban"></i>
                                        </button>
                                    </form>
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