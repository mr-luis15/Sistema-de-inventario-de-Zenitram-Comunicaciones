@extends('layouts.main')


@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection


@section('title', 'Panel de Planes')


@section('content')


    @include('layouts.menu')


    @include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Panel de Planes de internet</h1>
            <p>Aquí puedes visualizar y manejar toda la información de tus planes</p>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="data-table">
                    <div class="data-table-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Planes registrados</h3>
                        <div>

                            <button type="button" class="btn btn-sm btn-primary" onclick="showCreatePlanModal()">
                                <i class="fas fa-user-plus"></i> Agregar nuevo plan
                            </button>

                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="planTable">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Descripcion</th>
                                    <th>Precio</th>
                                    <th>Velocidad</th>
                                    <th>Folio</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse ($plans as $plan)

                                    @php

                                    $plan->price = '$' . number_format($plan->price, 2);
                                    $plan->speed = $plan->speed . 'MB';

                                    @endphp

                                    <tr id="row-planTable-{{ $plan->id }}">

                                        <td>{{ $plan->name }}</td>
                                        <td>{{ $plan->description }}</td>
                                        <td>{{ $plan->price }}</td>
                                        <td>{{ $plan->speed }}</td>
                                        <td>{{ $plan->folio }}</td>
                                        <td>

                                            <div class="button-group">

                                                <button class="action-btn btn btn-sm btn-outline-success edit-button" data-action="edit"
                                                    data-id="{{ $plan->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                <button class="action-btn btn btn-sm btn-outline-danger delete-button" data-action="delete"
                                                    data-id="{{ $plan->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>

                                            </div>
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td id="tag-element-none" class="text-center text-muted fst-italic">
                                            <i class="fas fa-info-circle me-2"></i> No hay planes registrados aún.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                        {{ $plans->links() }}

                    </div>
                </div>
            </div>
        </div>
    </div>


    @include('layouts._partials.error-div')

    @include('layouts.modals.form-plan-modal')

    @section('script')
        @vite('resources/js/modules/plans.js')
    @endsection


@endsection
