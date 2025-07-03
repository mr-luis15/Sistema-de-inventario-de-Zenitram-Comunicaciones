@extends('layouts.main')

@section('css', asset('css/app.css'))

@section('title', 'Panel de Usuarios')

@section('content')

@include('layouts.menu')

@include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Panel de Usuarios</h1>
            <p>Aquí puedes visualizar y manejar toda la información de tus usuarios</p>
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
                            
                            <a href="{{ route('email') }}" class="btn btn-sm btn-success">
                                <i class="fas fa-envelope"></i> Enviar correo
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover">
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
                                            <button class="action-btn btn btn-sm btn-outline-primary"
                                                onclick="viewUser({{ $user->id }})">
                                                <i class="fas fa-eye"></i>
                                            </button>

                                            <button class="action-btn btn btn-sm btn-outline-success"
                                                onclick="showEditUserModal({{ $user->id }})">
                                                <i class="fas fa-edit"></i>
                                            </button>

                                            <button class="action-btn btn btn-sm btn-outline-danger delete-user-button"
                                                data-user-id="{{ $user->id }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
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

    @include('layouts.show-user-modal')
    @include('layouts.create-user-modal')

@section('script')
    <script src="{{ asset('js/components/alerts.js') }}"></script>
    <script src="{{ asset('js/pages/pages.js') }}"></script>
    <script src="{{ asset('js/api/users.js') }}"></script>

    <script>

        function showUserModal() {
            const modal = new bootstrap.Modal(document.getElementById('create-user-modal'));
            modal.show();
        }

        async function showEditUserModal(id) {

            const userFileds = {
                name: document.getElementById('name-modal'),
                email: document.getElementById('email-modal'),
                phone: document.getElementById('phone-modal'),
                role: document.getElementById('role-modal')
            }

            const data = await getUser(id);

            for (let key in userFileds) {
                userFileds[key].value = data[key];
                //console.log(userFileds[key] + " : " + data[key]);
            }

            document.getElementById('title-modal').innerText = "Editar datos de usuario";
            document.getElementById('btn-create-user').innerText = "Actualizar datos";

            const modal = new bootstrap.Modal(document.getElementById('create-user-modal'));
            modal.show();
        }

    </script>

@endsection

@endsection
