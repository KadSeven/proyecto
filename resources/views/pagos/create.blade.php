@extends('layouts.app')
@section('title', 'Registrar Pago')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Registrar Pago</h1></div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="card card-success">
                <div class="card-header"><h3 class="card-title">Datos del Pago</h3></div>
                <form action="{{ route('pagos.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                            </div>
                        @endif

                        <div class="form-group">
                            <label>Factura Pendiente *</label>
                            <select name="factura_id" class="form-control select2" required id="sel-factura">
                                <option value="">-- Seleccionar factura --</option>
                                @foreach($facturas as $f)
                                <option value="{{ $f->id }}"
                                        data-saldo="{{ $f->saldopendiente }}"
                                        {{ old('factura_id') == $f->id ? 'selected' : '' }}>
                                    Factura #{{ $f->id }} — {{ $f->cliente->nombre ?? '' }}
                                    — Saldo: ${{ number_format($f->saldopendiente, 2) }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="alert alert-info d-none" id="info-saldo">
                            Saldo pendiente: <strong id="txt-saldo"></strong>
                        </div>

                        <div class="form-group">
                            <label>Método de Pago *</label>
                            <select name="metodo_pago_id" class="form-control" required>
                                <option value="">-- Seleccionar --</option>
                                @foreach($metodos as $m)
                                <option value="{{ $m->id }}" {{ old('metodo_pago_id') == $m->id ? 'selected' : '' }}>
                                    {{ $m->tipo }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Monto *</label>
                            <input type="number" step="0.01" name="monto" id="input-monto"
                                   class="form-control" value="{{ old('monto') }}" required min="0.01">
                        </div>

                        <div class="form-group">
                            <label>Fecha de Pago *</label>
                            <input type="date" name="fecha_pago" class="form-control"
                                   value="{{ old('fecha_pago', date('Y-m-d')) }}" required>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-success">Registrar Pago</button>
                        <a href="{{ route('pagos.index') }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection

@push('js')
<script>
$(function() {
    $('.select2').select2();

    $('#sel-factura').on('change', function() {
        const saldo = $(this).find(':selected').data('saldo');
        if (saldo) {
            $('#txt-saldo').text('$' + parseFloat(saldo).toFixed(2));
            $('#info-saldo').removeClass('d-none');
            $('#input-monto').attr('max', saldo);
        } else {
            $('#info-saldo').addClass('d-none');
        }
    });
});
</script>
@endpush