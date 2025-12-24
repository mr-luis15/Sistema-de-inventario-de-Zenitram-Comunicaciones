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
            <h1>Lista de servicios</h1>
            <p>Aquí puedes visualizar y manejar toda la información de tus servicios</p>
        </div>
        <div class="row">
            <div class="col-lg-12">

                {{-- Formulario para filtrar tados --}}
                <form method="GET" action="{{ route('services') }}" class="mb-3">
                    <div class="row g-2 align-items-center">

                        <div class="col-auto">
                            <input type="text" name="search" class="form-control"
                                placeholder="Buscar por dirección" value="{{ request('search') }}">
                        </div>

                        <div class="col-auto">
                            <select name="client" class="form-select">
                                <option value="">Todos los clientes</option>

                                @foreach ($clients as $client)
                                    <option value="{{ $client->id }}"
                                        {{ request('client') == $client->id ? 'selected' : '' }}>
                                        {{ $client->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="col-auto">
                            <select name="collaborator" class="form-select">
                                <option value="">Todos los colaboraores</option>

                                @foreach ($collaborators as $collaborator)
                                    <option value="{{ $collaborator->id }}"
                                        {{ request('collaborator') == $collaborator->id ? 'selected' : '' }}>
                                        {{ $collaborator->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="col-auto">
                            <select name="status" class="form-select">
                                <option value="">Todos los estatus</option>

                                <option value="completado" {{ request('status') == 'completado' ? 'selected' : '' }}>
                                    completado
                                </option>
                                <option value="reprogramado" {{ request('status') == 'reprogramado' ? 'selected' : '' }}>
                                    reprogramado
                                </option>
                                <option value="cancelado" {{ request('status') == 'cancelado' ? 'selected' : '' }}>
                                    cancelado
                                </option>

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
                        <h3 class="mb-0">Servicios asignados</h3>
                        <div>

                            <button type="button" class="update-btn" onclick="showCreateServiceModal()">
                                Asignar nuevo servicio
                            </button>

                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="serviceTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Cliente</th>
                                    <th>Colaborador</th>
                                    <th>Dirección</th>
                                    <th>Estado</th>
                                    <th>Fecha programada</th>
                                    <th>Hora programada</th>
                                    <th>Fecha completado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse ($services as $service)
                                    <tr id="row-serviceTable-{{ $service->id }}">

                                        <td>{{ $service->id }}</td>
                                        <td>{{ $service->client->name }}</td>
                                        <td>{{ $service->collaborator->name ?? 'Sin asignar' }}</td>
                                        <td>{{ $service->address }}</td>
                                        <x-status>{{ $service->status }}</x-status>
                                        <td>{{ $service->scheduled_at->format('d M Y') }}</td>
                                        <td>{{ $service->scheduled_at->format('H:i') }}</td>
                                        <td>{{ optional($service->completed_at)->format('d M Y') ?? 'Pendiente' }}</td>
                                        <td>

                                            <div class="button-group">

                                                <a href="{{ route('info.service', ['service' => $service->id]) }}"
                                                    class="action-btn btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                <button class="action-btn btn btn-sm btn-outline-success" data-action="edit"
                                                    data-id="{{ $service->id }}" data-status="{{ $service->status }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                <button class="action-btn btn btn-sm btn-outline-danger"
                                                    data-action="delete" data-id="{{ $service->id }}"
                                                    data-status="{{ $service->status }}">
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

    <script>
        const clearSearchBtn = document.getElementById('clear-search');

        clearSearchBtn.addEventListener('click', function() {
            window.location.href = "{{ route('services') }}"
        });
    </script>


    @include('layouts._partials.error-div')


    @include('layouts.modals.form-service-modal')


    @section('script')
        @vite('resources/js/modules/services/services.js')
    @endsection


@endsection
