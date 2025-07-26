@extends('layouts.main')

@section('css')
    @vite(['resources/css/custom/register.css', 'resources/js/style/register.js'])
@endsection

@section('title', 'Registrarse')

@section('content')

    <div class="register-container">
        <div class="register-header">
            <h2>Crea tu cuenta</h2>
            <p>Regístrate para comenzar tu experiencia</p>
        </div>

        <form>
            <div class="name-container">
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" placeholder="Nombre" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" placeholder="Apellido" required>
                </div>
            </div>

            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" placeholder="Correo electrónico" required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" id="password" placeholder="Contraseña" required>
                <div class="password-strength" id="password-strength"></div>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" placeholder="Confirmar contraseña" required>
            </div>

            <button type="submit" class="register-button">Crear Cuenta</button>

        </form>

        <div class="register-footer">
            <p>¿Ya tienes una cuenta? <a href="{{ route('login') }}">Iniciar Sesión</a></p>
        </div>
    </div>

    <script>
        // Validación básica de fortaleza de contraseña
        const passwordInput = document.getElementById('password');
        const passwordStrength = document.getElementById('password-strength');

        passwordInput.addEventListener('input', function() {
            const password = passwordInput.value;
            let strength = '';

            if (password.length === 0) {
                strength = '';
            } else if (password.length < 6) {
                strength = 'weak';
            } else if (password.length < 10) {
                strength = 'medium';
            } else {
                strength = 'strong';
            }

            passwordStrength.setAttribute('data-strength', strength);
        });
    </script>

@endsection
