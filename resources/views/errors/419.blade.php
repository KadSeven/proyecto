@extends('layouts.app_authentication')
@section('content')
<div class="error-page">
    <h2 class="headline text-info">419</h2>
    <div class="error-content">
        <h3><i class="fas fa-clock text-info"></i> Sesión expirada.</h3>
        <p>Tu sesión ha expirado. Por favor recarga la página.</p>
        <a href="{{ url('/') }}" class="btn btn-info">Volver al inicio</a>
    </div>
</div>
@endsection