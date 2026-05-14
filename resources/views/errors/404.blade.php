@extends('layouts.app_authentication')
@section('content')
<div class="error-page">
    <h2 class="headline text-warning">404</h2>
    <div class="error-content">
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! Página no encontrada.</h3>
        <p>No pudimos encontrar la página que buscabas.</p>
        <a href="{{ url('/home') }}" class="btn btn-warning">Ir al inicio</a>
    </div>
</div>
@endsection