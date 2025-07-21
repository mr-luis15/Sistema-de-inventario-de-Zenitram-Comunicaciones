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
                <div class="data-table">
                    <div class="data-table-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Provedores registrados</h3>
                        <div>

                            <button type="button" class="btn btn-sm btn-primary" onclick="showCreateSupplierModal()">
                                <i class="fas fa-user-plus"></i> Agregar nuevo provedor
                            </button>

                            <a href="{{ route('email') }}" class="btn btn-sm btn-success">
                                <i class="fas fa-envelope"></i> Enviar correo
                            </a>

                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="supplierTable">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Correo</th>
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
                                                <button class="action-btn btn btn-sm btn-outline-primary view-button"
                                                    data-id="{{ $supplier->id }}">
                                                    <i class="fas fa-eye"></i>
                                                </button>

                                                <button class="action-btn btn btn-sm btn-outline-success edit-button"
                                                    data-id="{{ $supplier->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                <button class="action-btn btn btn-sm btn-outline-danger delete-button"
                                                    data-id="{{ $supplier->id }}">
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


    @include('layouts.modals.form-supplier-modal')


@section('script')
    @vite('resources/js/pages/suppliers/suppliers.js')
@endsection


@endsection
