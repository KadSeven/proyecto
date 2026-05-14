@extends('layouts.app')
@section('title', 'Editar Método de Pago')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Editar Método de Pago</h1></div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="card card-warning">
                <div class="card-header"><h3 class="card-title">Actualizar</h3></div>
                <form action="{{ route('metodo_pagos.update', $metodo->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label>Tipo *</label>
                            <input type="text" name="tipo" class="form-control" value="{{ $metodo->tipo }}" required>
                        </div>
                        <div class="form-group">
                            <label>Estado</label>
                            <select name="estado" class="form-control">
                                <option value="activo"   {{ $metodo->estado=='activo'   ? 'selected':'' }}>Activo</option>
                                <option value="inactivo" {{ $metodo->estado=='inactivo' ? 'selected':'' }}>Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-warning">Actualizar</button>
                        <a href="{{ route('metodo_pagos.index') }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection