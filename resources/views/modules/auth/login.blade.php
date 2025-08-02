@extends('layouts.main')

@section('css')
    @vite(['resources/css/custom/login.css', 'resources/js/style/login.js'])
@endsection

@section('title', 'Iniciar sesion')

@section('content')

    <div class="login-container">
        <div class="login-header">
            <h2>Bienvenido</h2>
            <p>Inicia sesión para continuar</p>
        </div>

        <form action="{{ route('login') }}" method="POST">

            @csrf

            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="email" placeholder="Usuario o correo electrónico" required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Contraseña" required>
            </div>

            <div class="remember-forgot">
                <div class="remember-me">
                    {{--
                    <input type="checkbox" id="remember">
                    <label for="remember">Recordarme</label>
                    --}}
                </div>
                {{-- <a href="#" class="forgot-password">¿Olvidaste tu contraseña?</a> --}}
            </div>

            <hr>

            <button type="submit" class="login-button">Iniciar Sesión</button>

            <div class="divider">
                {{-- <span>o continuar con</span> --}}
            </div>
        </form>

        <div class="login-footer">
            <!--<p>¿No tienes una cuenta? <a href="{{--{{ route('register') }}--}}">Regístrate</a></p> -->
        </div>
    </div>

@endsection
