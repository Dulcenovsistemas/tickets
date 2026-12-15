
@extends('layouts.app')

@section('content')
<div class="login-page">

    <div class="background-shape shape-one"></div>
    <div class="background-shape shape-two"></div>
    <div class="background-glow"></div>

    <div class="login-card">

        <div class="login-header">
            <div class="login-icon">
                <i class="bi bi-ticket-perforated"></i>
            </div>

            <h1>Sistema de Tickets</h1>
            <p>Bienvenido, inicia sesión para continuar</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group mb-4">
                <label for="email">Correo electrónico</label>

                <div class="input-wrapper">
                    <i class="bi bi-person"></i>
                    <input
                        id="email"
                        type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Ingresa tu correo"
                        required
                        autofocus
                        autocomplete="email"
                    >
                </div>

                @error('email')
                    <span class="invalid-feedback d-block">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="password">Contraseña</label>

                <div class="input-wrapper">
                    <i class="bi bi-lock"></i>
                    <input
                        id="password"
                        type="password"
                        class="form-control @error('password') is-invalid @enderror"
                        name="password"
                        placeholder="Ingresa tu contraseña"
                        required
                        autocomplete="current-password"
                    >
                    <button type="button"
                            class="password-toggle"
                            onclick="togglePassword()">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>

                @error('password')
                    <span class="invalid-feedback d-block">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="login-options">
                <label class="remember-option">
                    <input
                        type="checkbox"
                        name="remember"
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    <span>Recordarme</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">
                        ¿Olvidaste tu contraseña?
                    </a>
                @endif
            </div>

            <button type="submit" class="btn-login">
                Iniciar sesión
                <i class="bi bi-arrow-right"></i>
            </button>

        </form>

        <div class="login-footer">
            <span>Sistema de Tickets</span>
            <p>Plataforma interna de gestión de incidencias</p>
        </div>

    </div>
</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');

        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>
@endsection
