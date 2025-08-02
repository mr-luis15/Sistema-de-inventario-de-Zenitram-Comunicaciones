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
            <h1>Panel de Usuarios</h1>
            <p>Aquí puedes visualizar y manejar toda la información de tus productos</p>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="data-table">
                    <div class="data-table-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Usuarios registrados</h3>
                        <div>

                            <button type="button" class="btn btn-sm btn-primary" onclick="showCreateUserModal()">
                                <i class="fas fa-user-plus"></i> Agregar nuevo usuario
                            </button>

                            <a href="{{ route('users.email') }}" class="btn btn-sm btn-success">
                                <i class="fas fa-envelope"></i> Enviar correo
                            </a>

                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="userTable">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Correo electróncio</th>
                                    <th>Estado</th>
                                    <th>Teléfono</th>
                                    <th>Rol</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($users as $user)

                                    <tr id="row-userTable-{{ $user->id }}">
                                        <td> {{ $user->name }} </td>
                                        <td> {{ $user->email }} </td>
                                        <x-status> {{ $user->status }} </x-status>
                                        <x-phone> {{ $user->phone }} </x-phone>
                                        <td> {{ $user->role }} </td>
                                        <td>
                                            <div class="button-group">
                                                <button class="action-btn btn btn-sm btn-outline-success edit-button" data-action="edit" data-id="{{ $user->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                <button class="action-btn btn btn-sm btn-outline-danger delete-button" data-action="delete" data-id="{{ $user->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                @endforeach

                            </tbody>
                        </table>

                        {{ $users->links() }}

                    </div>
                </div>
            </div>
        </div>
    </div>


    @include('layouts._partials.error-div')


    @include('layouts.modals.show-user-modal')


    @include('layouts.modals.form-user-modal')


@section('script')
    @vite('resources/js/modules/users.js')
@endsection


@endsection
