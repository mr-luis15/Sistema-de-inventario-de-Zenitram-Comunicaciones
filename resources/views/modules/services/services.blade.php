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
                        <h3 class="mb-0">Servicios registrados</h3>
                        <div>

                            <button type="button" class="btn btn-sm btn-primary" onclick="showCreateServiceModal()">
                                <i class="fas fa-user-plus"></i> Agregar nuevo servicio
                            </button>

                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="serviceTable">
                            <thead>
                                <tr>
                                    <th>Número de servicio</th>
                                    <th>Plan</th>
                                    <th>Cliente</th>
                                    <th>Estatus</th>
                                    <th>Fecha de inicio</th>
                                    <th>Fecha de finalización</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse ($services as $service)

                                    <tr id="row-serviceTable-{{ $service->id }}">

                                        <td>{{ $service->service_number }}</td>
                                        <td>{{ $service->plan->name }}</td>
                                        <td>{{ $service->client->name }}</td>
                                        <x-status>{{ $service->status }}</x-status>
                                        <td>{{ $service->start_date }}</td>
                                        <td>{{ $service->end_date ?? 'No terminado' }}</td>
                                        <td>
                                            <div class="button-group">
                                                <button class="action-btn btn btn-sm btn-outline-success" data-action="edit"
                                                    data-id="{{ $service->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="action-btn btn btn-sm btn-outline-danger" data-action="delete"
                                                    data-id="{{ $service->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td id="tag-element-none" class="text-center text-muted fst-italic">
                                            <i class="fas fa-info-circle me-2"></i> No hay servicios registrados aún.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>
                        </table>

                        {{ $services->links()  }}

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
