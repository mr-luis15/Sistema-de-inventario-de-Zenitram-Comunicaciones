@extends('layouts.main')

@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection

@section('title', 'Panel de Suscripciones')

@section('content')

    @include('layouts.menu')

    @include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Panel de Suscripciones</h1>
            <p>Aquí puedes visualizar y manejar toda la información de tus suscriptiones</p>
        </div>
        <div class="row">
            <div class="col-lg-12">


                <form method="GET" action="{{ route('subscriptions') }}" class="mb-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-auto">
                            <input type="text" style="width: 300px" name="search" class="form-control"
                                   placeholder="Buscar por numero de suscripción"
                                   value="{{ request('search') }}">
                        </div>

                        <div class="col-auto">
                            <select name="client" class="form-select">
                                <option value="">Todos los clientes</option>

                                @foreach($clients as $client)

                                    <option value="{{ $client->id }}" {{ request('client') == $client->id ? 'selected' : '' }}>
                                        {{ $client->name }}
                                    </option>

                                @endforeach

                            </select>
                        </div>

                        <div class="col-auto">
                            <select name="plan" class="form-select">
                                <option value="">Todos los planes</option>

                                @foreach($plans as $plan)

                                    <option value="{{ $plan->id }}" {{ request('plan') == $plan->id ? 'selected' : '' }}>
                                        {{ $plan->name }}
                                    </option>

                                @endforeach

                            </select>
                        </div>

                        <div class="col-auto">
                            <select name="status" class="form-select">
                                <option value="">Todos los estatus</option>
                                <option value="Activo" {{ request('status') == 'Activo' ? 'selected' : '' }}>Activo</option>
                                <option value="Suspendido" {{ request('status') == 'Suspendido' ? 'selected' : '' }}>Suspendido</option>
                                <option value="Terminado" {{ request('status') == 'Terminado' ? 'selected' : '' }}>Terminado</option>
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
                        <h3 class="mb-0">Suscripciones registradas</h3>
                        <div>

                            <button type="button" class="update-btn" onclick="showCreateSuscriptionModal()">
                                Agregar nueva suscripción
                            </button>

                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="suscriptionTable">
                            <thead>
                            <tr>
                                <th>Número de suscripción</th>
                                <th>Plan</th>
                                <th>Cliente</th>
                                <th>Estatus</th>
                                <th>Fecha de inicio</th>
                                <th>Fecha de finalización</th>
                                <th>Acciones</th>
                            </tr>
                            </thead>
                            <tbody>

                            @forelse ($suscriptions as $suscription)

                                <tr id="row-suscriptionTable-{{ $suscription->id }}">

                                    <td>{{ $suscription->suscription_number }}</td>
                                    <td>{{ $suscription->plan->name }}</td>
                                    <td>{{ $suscription->client->name }}</td>
                                    <x-status>{{ $suscription->status }}</x-status>
                                    <td>{{ $suscription->start_date->format('d/m/Y') }}</td>
                                    <td>{{ optional($suscription->end_date)->format('d/m/Y') ?? 'No terminado' }}</td>
                                    <td>
                                        <div class="button-group">

                                            <button class="action-btn btn btn-sm btn-outline-success" data-action="edit"
                                                    data-id="{{ $suscription->id }}">
                                                <i class="fas fa-edit"></i>
                                            </button>

                                            <button class="action-btn btn btn-sm btn-outline-danger"
                                                    data-action="delete"
                                                    data-id="{{ $suscription->id }}">
                                                <i class="fas fa-trash"></i>
                                            </button>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td id="tag-element-none" class="text-center text-muted fst-italic">
                                        <i class="fas fa-info-circle me-2"></i> No hay suscripciones registradas aún.
                                    </td>
                                </tr>

                            @endforelse

                            </tbody>
                        </table>

                        {{ $suscriptions->links()  }}

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const clearSearchBtn = document.getElementById('clear-search');

        clearSearchBtn.addEventListener('click', function () {
            window.location.href = "{{ route('subscriptions') }}";
        });
    </script>

    @include('layouts._partials.error-div')

    @include('layouts.modals.form-suscription-modal')

    @section('script')
        @vite('resources/js/modules/suscriptions.js')
    @endsection

@endsection
