@extends('app')

@section('title', 'Marcar asistencia')

@section('content')
<div class="qr-container bg-white min-h-screen flex items-center justify-center p-4">
    <div class="qr-card bg-white rounded-xl shadow-lg p-8 max-w-md w-full text-center">
        <h1 class="qr-title text-2xl font-bold text-gray-900 mb-2">Marcar asistencia</h1>
        <p class="qr-subtitle text-gray-600 mb-6">Escanea el código QR con la app del empleado</p>
        
        @if($valid)
            <div class="qr-code-container mb-6">
                {!! QrCode::size(250)->margin(2)->generate(url('/qr/' . $token->token)) !!}
            </div>
            <p class="qr-token-label text-sm text-gray-500 mb-1">Token: <span class="font-mono text-xs">{{ $token->token }}</span></p>
            <p class="qr-status qr-status-valid text-green-600 font-medium text-sm">
                Token válido por {{ $token->expires_at->diffForHumans() }}
            </p>
        @else
            <div class="qr-code-container mb-6 text-gray-400">
                <svg class="w-48 h-48 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <p class="qr-status qr-status-invalid text-red-600 font-medium">
                Token inválido o expirado
            </p>
        @endif
    </div>
</div>
@endsection
