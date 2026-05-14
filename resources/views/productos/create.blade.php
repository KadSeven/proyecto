@extends('layouts.app')

@section('title', 'Crear Nuevo Producto')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Nuevo Producto</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Datos del Producto</h3>
                        </div>
                        <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    {{-- nombre ya existe --}}
    <div class="form-group">
        <label>Descripción</label>
        <textarea name="descripcion" class="form-control" rows="3"></textarea>
    </div>
    <div class="form-group">
        <label>Precio de Venta</label>
        <input type="number" name="precio_venta" class="form-control" step="0.01" required>
    </div>
    <div class="form-group">
        <label>Stock Actual</label>
        <input type="number" name="stock" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Stock Mínimo</label>
        <input type="number" name="stock_minimo" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Imagen</label>
        <input type="file" name="imagen" class="form-control-file">
    </div>
    <div class="form-group">
        <label>Estado</label>
        <select name="estado" class="form-control">
            <option value="activo">Activo</option>
            <option value="inactivo">Inactivo</option>
        </select>
    </div>
                        {{-- El action apunta a productos.store para guardar los datos --}}
                        <form action="{{ route('productos.store') }}" method="POST">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="nombre">Nombre del Producto</label>
                                    <input type="text" name="nombre" class="form-control" id="nombre" placeholder="Ej: Monitor Gamer" required>
                                </div>
                                <div class="form-group">
                                    <label for="precio">Precio</label>
                                    <input type="number" name="precio" class="form-control" id="precio" step="0.01" placeholder="0.00" required>
                                </div>
                                <div class="form-group">
                                    <label for="estado">Estado</label>
                                    <select name="estado" class="form-control">
                                        <option value="1">Activo</option>
                                        <option value="0">Inactivo</option>
                                    </select>
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Guardar Producto</button>
                                <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection