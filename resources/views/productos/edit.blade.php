@extends('layouts.app')
@section('title', 'Editar Producto')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Editar Producto</h1></div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-warning">
                <div class="card-header"><h3 class="card-title">Actualizar Producto</h3></div>
                <form action="{{ route('productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label>Nombre *</label>
                            <input type="text" name="nombre" class="form-control" value="{{ $producto->nombre }}" required>
                        </div>
                        <div class="form-group">
                            <label>Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3">{{ $producto->descripcion }}</textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Precio Venta *</label>
                                    <input type="number" step="0.01" name="precio_venta" class="form-control" value="{{ $producto->precio_venta }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Stock *</label>
                                    <input type="number" name="stock" class="form-control" value="{{ $producto->stock }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Stock Mínimo *</label>
                                    <input type="number" name="stock_minimo" class="form-control" value="{{ $producto->stock_minimo }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Estado</label>
                            <select name="estado" class="form-control">
                                <option value="activo" {{ $producto->estado=='activo' ? 'selected' : '' }}>Activo</option>
                                <option value="inactivo" {{ $producto->estado=='inactivo' ? 'selected' : '' }}>Inactivo</option>
                            </select>
                        </div>
                        @if($producto->imagen)
                        <div class="form-group">
                            <label>Imagen actual:</label><br>
                            <img src="{{ asset('storage/'.$producto->imagen) }}" width="120">
                        </div>
                        @endif
                        <div class="form-group">
                            <label>Nueva Imagen</label>
                            <input type="file" name="imagen" class="form-control-file">
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-warning">Actualizar</button>
                        <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection