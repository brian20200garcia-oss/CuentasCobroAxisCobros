@extends('layouts.guest') {{-- <-- ¡ESTA ES LA CORRECCIÓN! --}}

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6"> {{-- Más estrecho para un formulario de login --}}
        
        <div class="text-center mb-4">
            <i class="fas fa-file-invoice-dollar fa-3x text-primary"></i>
            <h3 class="mt-2">Gestión Cuentas de Cobro</h3>
        </div>

        <div class="card shadow">
            <div class="card-header text-center fs-5">{{ __('Iniciar Sesión') }}</div>

            <div class="card-body p-4">
                
                {{-- Mensaje de credenciales incorrectas --}}
                @error('email')
                    <div class="alert alert-danger" role="alert">
                        {{ $message }}
                    </div>
                @enderror

                <form method="POST" action="{{ route('login') }}">
                    @csrf 

                    <div class="form-floating mb-3">
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="correo@ejemplo.com">
                        <label for="email">{{ __('Correo Electrónico') }}</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Contraseña">
                        <label for="password">{{ __('Contraseña') }}</label>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">
                                {{ __('Recordarme') }}
                            </label>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-sign-in-alt"></i> {{ __('Iniciar Sesión') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection