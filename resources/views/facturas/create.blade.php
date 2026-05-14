@extends('layouts.app')
@section('title', 'Nueva Factura')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Nueva Factura</h1></div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <form action="{{ route('facturas.store') }}" method="POST" id="form-factura">
                @csrf
                <div class="card card-success">
                    <div class="card-header"><h3 class="card-title">Datos de la Venta</h3></div>
                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Cliente *</label>
                                    <select name="cliente_id" class="form-control select2" required>
                                        <option value="">-- Seleccionar cliente --</option>
                                        @foreach($clientes as $c)
                                        <option value="{{ $c->id }}">{{ $c->nombre }} - {{ $c->documento }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tipo de Pago *</label>
                                    <select name="tipopago" class="form-control" required>
                                        <option value="contado">Contado</option>
                                        <option value="credito">Crédito</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <hr>
                        <h5>Productos</h5>

                        {{-- Selector para añadir producto --}}
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <select id="select-producto" class="form-control select2">
                                    <option value="">-- Seleccionar producto --</option>
                                    @foreach($productos as $p)
                                    <option value="{{ $p->id }}"
                                            data-precio="{{ $p->precio_venta }}"
                                            data-nombre="{{ $p->nombre }}"
                                            data-stock="{{ $p->stock }}">
                                        {{ $p->nombre }} — ${{ number_format($p->precio_venta,2) }} (Stock: {{ $p->stock }})
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <input type="number" id="input-cantidad" class="form-control" placeholder="Cantidad" min="1" value="1">
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-primary" id="btn-agregar">
                                    <i class="fas fa-plus"></i> Agregar
                                </button>
                            </div>
                        </div>

                        {{-- Tabla de productos agregados --}}
                        <table class="table table-bordered" id="tabla-detalle">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Producto</th>
                                    <th>Precio Unit.</th>
                                    <th>Cantidad</th>
                                    <th>Subtotal</th>
                                    <th>Quitar</th>
                                </tr>
                            </thead>
                            <tbody id="detalle-body"></tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-right"><strong>TOTAL:</strong></td>
                                    <td colspan="2"><strong id="total-display">$0.00</strong></td>
                                </tr>
                            </tfoot>
                        </table>

                        {{-- Inputs ocultos que se envían al controller --}}
                        <div id="inputs-ocultos"></div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-success" id="btn-guardar" disabled>
                            <i class="fas fa-save"></i> Guardar Factura
                        </button>
                        <a href="{{ route('facturas.index') }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection

@push('js')
<script>
let productos = [];

$('#btn-agregar').on('click', function() {
    const sel = $('#select-producto');
    const id       = sel.val();
    const nombre   = sel.find(':selected').data('nombre');
    const precio   = parseFloat(sel.find(':selected').data('precio'));
    const stock    = parseInt(sel.find(':selected').data('stock'));
    const cantidad = parseInt($('#input-cantidad').val());

    if (!id) { alert('Selecciona un producto.'); return; }
    if (cantidad < 1 || cantidad > stock) { alert('Cantidad inválida o supera el stock (' + stock + ').'); return; }

    // Si ya existe, solo suma cantidad
    const existe = productos.find(p => p.id == id);
    if (existe) {
        existe.cantidad += cantidad;
        existe.subtotal = existe.precio * existe.cantidad;
    } else {
        productos.push({ id, nombre, precio, cantidad, subtotal: precio * cantidad });
    }

    renderTabla();
    sel.val('').trigger('change');
    $('#input-cantidad').val(1);
});

function renderTabla() {
    let html = '';
    let total = 0;
    let inputsHtml = '';

    productos.forEach((p, i) => {
        total += p.subtotal;
        html += `<tr>
            <td>${p.nombre}</td>
            <td>$${p.precio.toFixed(2)}</td>
            <td>${p.cantidad}</td>
            <td>$${p.subtotal.toFixed(2)}</td>
            <td><button type="button" class="btn btn-sm btn-danger btn-quitar" data-index="${i}">
                <i class="fas fa-trash"></i></button></td>
        </tr>`;
        inputsHtml += `<input type="hidden" name="productos[${i}][id]" value="${p.id}">
                       <input type="hidden" name="productos[${i}][cantidad]" value="${p.cantidad}">`;
    });

    $('#detalle-body').html(html);
    $('#inputs-ocultos').html(inputsHtml);
    $('#total-display').text('$' + total.toFixed(2));
    $('#btn-guardar').prop('disabled', productos.length === 0);
}

$(document).on('click', '.btn-quitar', function() {
    productos.splice($(this).data('index'), 1);
    renderTabla();
});

// Inicializar Select2
$(function() { $('.select2').select2(); });
</script>
@endpush