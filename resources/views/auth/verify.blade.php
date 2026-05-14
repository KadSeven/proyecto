@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-4">
    <div class="relative w-full max-w-lg">
        <div class="absolute -top-12 -left-12 w-32 h-32 bg-indigo-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob"></div>
        <div class="absolute -bottom-12 -right-12 w-32 h-32 bg-blue-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000"></div>

        <div class="relative backdrop-blur-2xl bg-white/60 border border-white/80 rounded-[2.5rem] shadow-2xl p-10 overflow-hidden">
            
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-indigo-100/50 rounded-3xl mb-4 border border-indigo-200 shadow-inner">
                    <span class="text-4xl">📧</span>
                </div>
                <h2 class="text-3xl font-bold text-gray-800 tracking-tight italic">
                    {{ __('Verifica tu correo') }}
                </h2>
                <div class="h-1 w-12 bg-indigo-500 mx-auto mt-2 rounded-full"></div>
            </div>

            <div class="space-y-6 text-center">
                @if (session('resent'))
                    <div class="bg-green-500/20 border border-green-500/40 text-green-800 px-6 py-4 rounded-2xl text-sm font-medium animate-bounce" role="alert">
                        ✨ {{ __('Se ha enviado un nuevo enlace de verificación a tu correo.') }}
                    </div>
                @endif

                <p class="text-gray-600 leading-relaxed italic">
                    {{ __('Antes de continuar, por favor revisa tu bandeja de entrada para encontrar el enlace de verificación.') }}
                </p>

                <p class="text-gray-500 text-sm italic">
                    {{ __('¿No recibiste el correo?') }}
                </p>

                <form class="inline-block w-full" method="POST" action="{{ route('verification.resend') }}">
                    @csrf
                    <button type="submit" class="w-full bg-gray-900 hover:bg-black text-white font-bold py-4 px-8 rounded-2xl transition-all transform hover:scale-[1.02] shadow-xl hover:shadow-2xl">
                        {{ __('Solicitar otro enlace') }}
                    </button>
                </form>

                <div class="pt-4">
                    <a href="{{ url('/') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-semibold transition-colors underline decoration-2 underline-offset-4">
                        Regresar al inicio
                    </a>
                </div>
            </div>

            <div class="absolute top-0 right-0 -mr-10 -mt-10 w-40 h-40 bg-white/30 rounded-full blur-3xl pointer-events-none"></div>
        </div>
    </div>
</div>

<style>
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    .animate-blob {
        animation: blob 7s infinite;
    }
    .animation-delay-2000 {
        animation-delay: 2s;
    }
</style>
@endsection