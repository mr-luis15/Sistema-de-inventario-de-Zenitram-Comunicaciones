@extends('layouts.main')


@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection


@section('title', 'Mis servicios asignados')


@section('content')


    @include('layouts.menu')


    @include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Mis servicios asignados</h1>
            <p>Aquí puedes visualizar y manejar toda la información de tus servicios</p>
        </div>
        <div class="row">
            <div class="col-lg-12">

                <div class="data-table">
                    <div class="data-table-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Servicios asignados</h3>
                        <div>
                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="serviceTable">
                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Dirección</th>
                                    <th>Estado</th>
                                    <th>Fecha programada</th>
                                    <th>Fecha completado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse ($assignedServices as $service)

                                    <tr id="row-serviceTable-{{ $service->id }}">

                                        <td>{{ $service->client->name }}</td>
                                        <td>{{ $service->address }}</td>
                                        <x-status>{{ $service->status }}</x-status>
                                        <td>{{ $service->scheduled_at->format('d M Y') }}</td>
                                        <td>{{ optional($service->completed_at)->format('d M Y') ?? 'Pendiente' }}</td>
                                        <td>

                                            <div class="button-group">

                                                <a class="update-btn" href="{{ route('info.service', ['service' => $service->id]) }}">
                                                    <i class="fas fa-eye"></i> Ver informacion del servicio
                                                </a>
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
                    </div>
                </div>

            </div>
        </div>
    </div>


    @section('script')
        @vite('resources/js/modules/services/services.js')
    @endsection


@endsection
