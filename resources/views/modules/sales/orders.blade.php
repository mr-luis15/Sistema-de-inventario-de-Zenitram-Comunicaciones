@extends('layouts.main')

@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection

@section('title', 'Panel de Ventas')

@section('content')

    @include('layouts.menu')

    @include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Panel de Pedidos</h1>
            <p>Aquí puedes visualizar y manejar toda la información de tus ventas</p>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="data-table">
                    <div class="data-table-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Ventas registradas</h3>
                        <div>

                            <a type="button" class="btn btn-sm btn-primary" href="{{ route('sales.create') }}">
                                <i class="fas fa-user-plus"></i> Agregar nueva venta
                            </a>

                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="saleTable">
                            <thead>
                            <tr>
                                <th>Número de venta</th>
                                <th>Cliente</th>
                                <th>Colaborador</th>
                                <th>Fecha de venta</th>
                                <th>Total</th>
                                <th>Estatus</th>
                                <th>Acciones</th>
                            </tr>
                            </thead>
                            <tbody>

                            @forelse ($sales as $sale)

                                <tr id="row-saleTable-{{ $sale->id }}">

                                    <td>{{ $sale->sale_number }}</td>
                                    <td>{{ $sale->client->name }}</td>
                                    <td>{{ $sale->collaborator->name }}</td>
                                    <td>{{ $sale->date }}</td>
                                    <td>{{ $sale->total }}</td>
                                    <x-status>{{ $sale->status }}</x-status>

                                    <td>
                                        <div class="button-group">
                                            <button class="action-btn btn btn-sm btn-outline-success" data-action="edit"
                                                    data-id="{{ $sale->id }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="action-btn btn btn-sm btn-outline-danger" data-action="delete"
                                                    data-id="{{ $sale->id }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td id="tag-element-none" class="text-center text-muted fst-italic" colspan="7">
                                        <i class="fas fa-info-circle me-2"></i> No hay ventas registradas aún.
                                    </td>
                                </tr>

                            @endforelse

                            </tbody>
                        </table>

                        {{ $sales->links()  }}

                    </div>
                </div>
            </div>
        </div>
    </div>


    @include('layouts._partials.error-div')

    @include('layouts.modals.form-sale-modal')

    @section('script')
        @vite('resources/js/modules/sales.js')
    @endsection


@endsection
