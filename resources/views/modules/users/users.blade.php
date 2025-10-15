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


                <form method="GET" action="{{ route('users') }}" class="mb-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-auto">
                            <input type="text"style="width: 380px" name="search" class="form-control"
                                   placeholder="Buscar por nombre, correo eletrocino, telefono o prefijo"
                                   value="{{ request('search') }}">
                        </div>

                        <div class="col-auto">
                            <select name="status" class="form-select">
                                <option value="">Todos los estados</option>
                                <option value="Activo" {{ request('status') == 'Activo' ? 'selected' : '' }}>Activo</option>
                                <option value="No activo" {{ request('status') == 'No activo' ? 'selected' : '' }}>No activo</option>
                            </select>
                        </div>

                        <div class="col-auto">
                            <select name="role" class="form-select">
                                <option value="">Todos los roles</option>
                                <option value="Administrador" {{ request('role') == 'Administrador' ? 'selected' : '' }}>Administrador</option>
                                <option value="Colaborador" {{ request('role') == 'Colaborador' ? 'selected' : '' }}>Colaborador</option>
                                <option value="Cliente" {{ request('role') == 'Cliente' ? 'selected' : '' }}>Cliente</option>
                            </select>
                        </div>

                        <div class="col-auto">
                            <button type="submit" class="update-btn">
                                <i class="fas fa-search"></i> Filtrar
                            </button>
                            <button type="button" id="clear-search" class="update-btn-gray">
                                <i class="fas fa-undo"></i> Limpiar
                            </button>
                        </div>
                    </div>
                </form>



                <div class="data-table">
                    <div class="data-table-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Usuarios registrados</h3>
                        <div>

                            <button type="button" class="update-btn" onclick="showCreateUserModal()">
                                <i class="fas fa-user-plus"></i> Agregar nuevo usuario
                            </button>

                            {{--
                            <a href="{{ route('users.email') }}" class="update-btn-success">
                                <i class="fas fa-envelope"></i> Enviar correo
                            </a>
                            --}}

                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="userTable">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Correo electróncio</th>
                                    <th>Estado</th>
                                    <th>Prefijo</th>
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
                                        <td>{{ $user->prefix }}</td>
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

    <script>
        const clearSearchBtn = document.getElementById('clear-search');

        clearSearchBtn.addEventListener('click', function () {
           window.location.href = "{{ route('users') }}";
        });
    </script>

    @include('layouts._partials.error-div')

    @include('layouts.modals.form-user-modal')


@section('script')
    @vite('resources/js/modules/users.js')
@endsection


@endsection
