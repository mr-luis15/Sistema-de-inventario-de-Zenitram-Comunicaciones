@extends('layouts.main')


@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection


@section('title', 'Panel de Servicios')


@section('content')


    @include('layouts.menu')


    @include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Panel de Servicios</h1>
            <p>Aquí puedes visualizar y manejar toda la información de tus servicios</p>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="data-table">
                    <div class="data-table-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Servicios asignados</h3>
                        <div>

                            <button type="button" class="btn btn-sm btn-primary" onclick="showCreateServiceModal()">
                                <i class="fas fa-user-plus"></i> Asignar nuevo servicio
                            </button>

                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="serviceTable">
                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Colaborador</th>
                                    <th>Dirección</th>
                                    <th>Estado</th>
                                    <th>Fecha programada</th>
                                    <th>Fecha completado</th>
                                    {{-- <th>Observaciones</th> --}}
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse ($services as $service)

                                    <tr id="row-serviceTable-{{ $service->id }}">

                                        <td>{{ $service->client->name }}</td>
                                        <td>{{ $service->collaborator->name ?? 'Sin asignar' }}</td>
                                        <td>{{ $service->address }}</td>
                                        <x-status>{{ $service->status }}</x-status>
                                        <td>{{ $service->scheduled_at->format('d M Y') }}</td>
                                        <td>{{ optional($service->completed_at)->format('d M Y') ?? 'Pendiente' }}</td>
                                        {{-- <td>{{ $service->observations }}</td> --}}
                                        <td>

                                            <div class="button-group">

                                                <button class="action-btn btn btn-sm btn-outline-success" data-action="edit"
                                                    data-id="{{ $service->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                <button class="action-btn btn btn-sm btn-outline-danger"
                                                    data-action="delete" data-id="{{ $service->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>

                                            </div>

                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No hay servicios registrados</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        {{ $services->links() }}

                    </div>
                </div>
            </div>
        </div>
    </div>


    @include('layouts._partials.error-div')


    @include('layouts.modals.form-service-modal')


    @section('script')
        @vite('resources/js/modules/services.js')
    @endsection


@endsection
