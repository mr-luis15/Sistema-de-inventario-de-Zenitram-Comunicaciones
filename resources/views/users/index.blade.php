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

                    <!-- RECORDAR HACER UNA FUNCION FETCH QUE SOLICITE REGISTROS DE 10 EN DIES CON DOS VARIABLES
                            GLOBALES DE JS QUE INDICEN QUE INNTERVALO DE REGISTROS PEDIR Y UN BOTON QUE HAGA LA PETICION
                            CADA VEZ QUE QUEREMOS QUE SE VEAN LOS SIGUIENTES 10 REGISTROS -->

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
    @include('layouts.modals.form-user-modal')

@section('script')

    <script src="{{ asset('js/components/alerts.js') }}"></script>
    <script src="{{ asset('js/pages/pages.js') }}"></script>
    <script src="{{ asset('js/api/users.js') }}"></script>

    <script>
        const phonePrefixes = {
            "Estados Unidos": "+1",
            "México": "+52",
            "Canadá": "+1",
            "Brasil": "+55",
            "Argentina": "+54",
            "Reino Unido": "+44",
            "Alemania": "+49",
            "Francia": "+33",
            "Italia": "+39",
            "España": "+34",
            "Rusia": "+7",
            "China": "+86",
            "India": "+91",
            "Japón": "+81",
            "Corea del Sur": "+82",
            "Australia": "+61",
            "Nueva Zelanda": "+64",
            "Sudáfrica": "+27",
            "Nigeria": "+234",
            "Egipto": "+20",
            "Turquía": "+90",
            "Arabia Saudita": "+966",
            "Emiratos Árabes Unidos": "+971",
            "Indonesia": "+62",
            "Pakistán": "+92",
            "Bangladés": "+880",
            "Vietnam": "+84",
            "Filipinas": "+63",
            "Tailandia": "+66",
            "Malasia": "+60",
            "Singapur": "+65",
            "Israel": "+972",
            "Ucrania": "+380",
            "Polonia": "+48",
            "Países Bajos": "+31",
            "Bélgica": "+32",
            "Suecia": "+46",
            "Noruega": "+47",
            "Dinamarca": "+45",
            "Suiza": "+41",
            "Portugal": "+351",
            "Grecia": "+30",
            "Irlanda": "+353",
            "Chile": "+56",
            "Colombia": "+57",
            "Perú": "+51",
            "Venezuela": "+58",
            "Cuba": "+53",
            "Kenia": "+254",
            "Marruecos": "+212"
        };


        const roleUsers = {
            "Administrador": "Administrador",
            "Colaborador": "Colaborador",
            "Cliente": "Cliente"
        }

        const statusUsers = {
            "Activo": "Activo",
            "No activo": "No activo",
        }


        const userFieldsModal = {
            name: document.getElementById('name-modal'),
            email: document.getElementById('email-modal'),
            phone: document.getElementById('phone-modal'),
            role: document.getElementById('role-modal'),
            prefix: document.getElementById('prefix-modal'),
            status: document.getElementById('status-modal')
        }

        function showCreateUserModal() {

            for (let key in userFieldsModal) {

                if (!(userFieldsModal[key] instanceof HTMLSelectElement)) {
                    userFieldsModal[key].value = '';

                } else {

                    switch (userFieldsModal[key].id) {
                        case 'role-modal':
                            insertDataInOptions(userFieldsModal[key], roleUsers);
                            break;
                        case 'prefix-modal':
                            insertDataInOptions(userFieldsModal[key], phonePrefixes);
                            break;
                        case 'status-modal':
                            insertDataInOptions(userFieldsModal[key], statusUsers);
                            break;
                    }
                }
            }
            document.getElementById('title-modal').innerText = "Agregar nuevo usuario";
            document.getElementById('btn-submit-user-modal').innerText = "Crear";

            const modal = new bootstrap.Modal(document.getElementById('form-user-modal'));
            modal.show();
        }

        async function showEditUserModal(id) {

            const data = await getUser(id);

            for (let key in userFieldsModal) {
                if (!(userFieldsModal[key] instanceof HTMLSelectElement)) {
                    userFieldsModal[key].value = data[key];

                } else {

                    switch (userFieldsModal[key].id) {
                        case 'role-modal':
                            insertDataInOptions(userFieldsModal[key], roleUsers);
                            userFieldsModal[key].value = data[key];
                            break;
                        case 'prefix-modal':
                            insertDataInOptions(userFieldsModal[key], phonePrefixes);
                            userFieldsModal[key].value = data[key];
                            break;
                        case 'status-modal':
                            insertDataInOptions(userFieldsModal[key], statusUsers);
                            userFieldsModal[key].value = data[key];
                            break;
                    }
                }
            }

            document.getElementById('title-modal').innerText = "Editar datos de usuario";
            document.getElementById('btn-submit-user-modal').innerText = "Actualizar datos";

            const modal = new bootstrap.Modal(document.getElementById('form-user-modal'));
            modal.show();
        }


        function insertDataInOptions(select, data) {

            select.innerText = '';

            for (let key in data) {
                const option = document.createElement('option');
                option.innerText = key;
                option.value = data[key];
                select.appendChild(option);
            }

        }
    </script>

@endsection

@endsection
