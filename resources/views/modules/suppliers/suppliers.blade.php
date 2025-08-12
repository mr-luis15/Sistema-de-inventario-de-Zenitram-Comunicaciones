@extends('layouts.main')


@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection


@section('title', 'Panel de Provedores')


@section('content')


    @include('layouts.menu')


    @include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Panel de Provedores</h1>
            <p>Aquí puedes visualizar y manejar toda la información de tus provedores</p>
        </div>
        <div class="row">
            <div class="col-lg-12">



                <!-- Formulario de búsqueda y filtros -->
                <form method="GET" action="{{ route('suppliers') }}" class="mb-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-auto">
                            <input type="text" style="width: 350px" name="search" class="form-control"
                                   placeholder="Buscar por cualquier dato del proveedor"
                                   value="{{ request('search') }}">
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
                        <h3 class="mb-0">Provedores registrados</h3>
                        <div>

                            <button type="button" class="update-btn" onclick="showCreateSupplierModal()">
                                Agregar nuevo provedor
                            </button>

                            {{--
                            <a href="{{ route('suppliers.email') }}" class="update-btn-success">
                                <i class="fas fa-envelope"></i> Enviar correo
                            </a>
                            --}}

                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="supplierTable">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Correo electrónico</th>
                                    <th>Prefijo</th>
                                    <th>Teléfono</th>
                                    <th>Pais</th>
                                    <th>Estado</th>
                                    <th>Ciudad</th>
                                    <th>Direccion</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($suppliers as $supplier)
                                    <tr id="row-supplierTable-{{ $supplier->id }}">

                                        <td>{{ $supplier->name }}</td>
                                        <td>{{ $supplier->email }}</td>
                                        <td>{{ $supplier->prefix }}</td>
                                        <td class="phone-td">{{ $supplier->phone }}</td>
                                        <td>{{ $supplier->country }}</td>
                                        <td>{{ $supplier->state }}</td>
                                        <td>{{ $supplier->city }}</td>
                                        <td>{{ $supplier->address }}</td>


                                        <td>
                                            <div class="button-group">

                                                <button class="action-btn btn btn-sm btn-outline-success edit-button" data-action="edit"
                                                    data-id="{{ $supplier->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                <button class="action-btn btn btn-sm btn-outline-danger delete-button" data-action="delete"
                                                    data-id="{{ $supplier->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>

                        {{  $suppliers->links() }}

                    </div>
                </div>
            </div>
        </div>
    </div>


    @include('layouts._partials.error-div')

    @include('layouts.modals.form-supplier-modal')

    <script>
        const clearSearchBtn = document.getElementById('clear-search');

        clearSearchBtn.addEventListener('click', function () {
            window.location.href = "{{ route('suppliers') }}";
        });
    </script>

@section('script')
    @vite('resources/js/modules/suppliers.js')
@endsection


@endsection
