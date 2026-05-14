@extends('layouts.app_authentication')

@section('title', 'Bienvenido')

@section('content')
    <div class="login-box">
        <div class="card card-outline card-primary">
            <div class="card-header text-center">
                {{-- Logo de la empresa --}}
                <img src="{{ asset('backend/dist/img/logo_audysoft.png') }}" alt="Logo" class="img-fluid">
            </div>
            
            <div class="card-body">
                <div class="text-center mb-4">
                    <h3 class="font-weight-light uppercase tracking-widest">{{ __('Bienvenido') }}</h3>
                    <hr style="width: 50px; border-top: 3px solid #007bff;">
                </div>

                <p class="login-box-msg">Selecciona una opción para continuar</p>

                <div class="social-auth-links text-center mt-2 mb-3">
                    {{-- Botón de Iniciar Sesión --}}
                    <a href="{{ route('login') }}" class="btn btn-block btn-primary py-2">
                        <i class="fas fa-sign-in-alt mr-2"></i> {{ __('Iniciar Sesión') }}
                    </a>
                    
                    <div class="text-center my-3">
                        <span class="text-muted">o</span>
                    </div>

                    {{-- Enlace de Registro --}}
                    <a href="{{ route('register') }}" class="btn btn-block btn-outline-secondary py-2">
                        {{ __('¿No tienes cuenta? Regístrate') }}
                    </a>
                </div>
            </div>
            </div>
        </div>
@endsection