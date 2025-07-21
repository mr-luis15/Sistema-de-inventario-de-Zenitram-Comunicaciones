@extends('layouts.main')

@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection

@section('title', 'Perfil')

@section('content')

    @include('layouts.menu')

    @include('layouts.topbar')

    <div id="main-content">

        <div class="inventory-profile">
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <h1> {{ $user->name }} </h1>
                <div class="role-badge"> {{ $user->role }} </div>
            </div>

            <div class="row">
                <div class="col-md-6">

                    <div class="user-info-card">
                        <div class="card-header">
                            <i class="fas fa-user-circle me-2"></i>Información Personal
                        </div>
                        <div class="card-body">
                            <div class="info-row">
                                <div class="info-label">Nombre completo:</div>
                                <div class="info-value"> {{ $user->name }} </div>
                            </div>
                            <div class="info-row">
                                <div class="info-label">Rol:</div>
                                <div class="info-value"> {{ $user->role }} </div>
                            </div>
{{--                             
                            <div class="info-row">
                                <div class="info-label">Departamento:</div>
                                <div class="info-value">Logística</div>
                            </div> --}}
                            <div class="info-row">
                                <div class="info-label">Fecha de registro:</div>
                                <div class="info-value"> {{ $user->created_at->format('d - m - Y') }} </div>
                            </div>
                        </div>
                    </div>

                    <div class="user-info-card">
                        <div class="card-header">
                            <i class="fas fa-address-card me-2"></i>Información de Contacto
                        </div>
                        <div class="card-body">
                            <div class="info-row">
                                <div class="info-label">Prefijo:</div>
                                <div class="info-value">{{ $user->prefix }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-label">Teléfono:</div>
                                <div id="phone-info" class="info-value phone-td">{{ $user->phone }}</div>
                            </div>
                            <div class="info-row">
                                <div class="info-label">Correo electronico:</div>
                                <div class="info-value"> {{ $user->email }} </div>
                            </div>

                            {{-- <div class="info-row">
                                <div class="info-label">Horario:</div>
                                <div class="info-value">Lunes-Viernes, 9:00-18:00</div>
                            </div> --}}

                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <form class="password-form">
                        <h3 class="form-title">
                            <i class="fas fa-lock me-2"></i>Cambiar Contraseña
                        </h3>

                        <div class="form-group">
                            <label class="form-label">Contraseña actual</label>
                            <div class="password-input">
                                <input type="password" id="current_password" name="curent_password" class="form-control"
                                    placeholder="Ingrese su contraseña actual">
                                <span class="toggle-password">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Nueva contraseña</label>
                            <div class="password-input">
                                <input type="password" id="new_password" name="new_password" class="form-control"
                                    placeholder="Ingrese nueva contraseña">
                                <span class="toggle-password">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                            <small class="form-text text-muted">Mínimo 8 caracteres, incluir números y símbolos</small>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Confirmar nueva contraseña</label>
                            <div class="password-input">
                                <input type="password" id="new_password_confirmation" name="new_password_confirmation"
                                    class="form-control" placeholder="Confirme la nueva contraseña">
                                <span class="toggle-password">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                        </div>

                        <button type="button" id="send-password" class="btn btn-save mt-4">
                            <i class="fas fa-save me-2"></i>Guardar Cambios
                        </button>
                    </form>
                </div>
            </div>

            <div class="last-login">
                <i class="fas fa-clock me-2"></i>Último inicio de sesión: 20 Jun 2025, 09:15 AM desde Madrid, España
            </div>
        </div>
    </div>


    @include('layouts._partials.error-div')



@section('script')
    @vite('resources/js/pages/profile/profile.js')
@endsection

@endsection
