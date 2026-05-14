@extends('layouts.app_authentication')
@section('content')
<div class="error-page">
    <h2 class="headline text-danger">500</h2>
    <div class="error-content">
        <h3><i class="fas fa-exclamation-circle text-danger"></i> Error interno del servidor.</h3>
        <p>Algo salió mal. Comunícate con el administrador.</p>
        <a href="{{ url('/home') }}" class="btn btn-danger">Ir al inicio</a>
    </div>
</div>
@endsection