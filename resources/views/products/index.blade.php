@extends('layouts.main')

@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection

@section('title', 'Panel de Usuarios')

@section('content')

    @include('layouts.menu')

    @include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Panel de Productos</h1>
            <p>Aquí puedes visualizar y manejar toda la información de tus productos</p>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="data-table">
                    <div class="data-table-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Productos registrados</h3>
                        <div>
                            <button type="button" class="btn btn-sm btn-primary" onclick="showCreateUserModal()">
                                <i class="fas fa-user-plus"></i> Agregar nuevo producto
                            </button>

                            <a href="{{ route('email') }}" class="btn btn-sm btn-success">
                                <i class="fas fa-envelope"></i> Enviar correo
                            </a>
                        </div>
                    </div>

                    <!-- RECORDAR HACER UNA FUNCION FETCH QUE SOLICITE REGISTROS DE 10 EN DIES CON DOS VARIABLES
                                     GLOBALES DE JS QUE INDICEN QUE INNTERVALO DE REGISTROS PEDIR Y UN BOTON QUE HAGA LA PETICION
                                     CADA VEZ QUE QUEREMOS QUE SE VEAN LOS SIGUIENTES 10 REGISTROS -->

                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="userTable">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Correo</th>
                                    <th>Estado</th>
                                    <th>Teléfono</th>
                                    <th>Rol</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($users as $user)
                                    <tr id="row-user-{{ $user->id }}">

                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td><span class="status-badge">{{ $user->status }}</span></td>
                                        <td class="phone-td">{{ $user->phone }}</td>
                                        <td>{{ $user->role }}</td>
                                        <td>
                                            <div class="button-group">
                                                <button class="action-btn btn btn-sm btn-outline-primary view-user-button"
                                                    data-user-id="{{ $user->id }}">
                                                    <i class="fas fa-eye"></i>
                                                </button>

                                                <button class="action-btn btn btn-sm btn-outline-success edit-user-button"
                                                    data-user-id="{{ $user->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                <button class="action-btn btn btn-sm btn-outline-danger delete-user-button"
                                                    data-user-id="{{ $user->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('layouts._partials.error-div')
    @include('layouts.modals.show-user-modal')
    @include('layouts.modals.form-user-modal')

@section('script')
    @vite('resources/js/pages/users/users.js')
@endsection

@endsection
