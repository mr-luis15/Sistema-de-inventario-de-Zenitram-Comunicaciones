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
                <div class="data-table">
                    <div class="data-table-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Suscripciones registradas</h3>
                        <div>

                            <button type="button" class="btn btn-sm btn-primary" onclick="showCreateSuscriptionModal()">
                                <i class="fas fa-user-plus"></i> Agregar nuevo suscripcion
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
                                    <td>{{ $suscription->start_date }}</td>
                                    <td>{{ $suscription->end_date ?? 'No terminado' }}</td>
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


    @include('layouts._partials.error-div')

    @include('layouts.modals.form-suscription-modal')

    @section('script')
        @vite('resources/js/modules/suscriptions.js')
    @endsection

@endsection
