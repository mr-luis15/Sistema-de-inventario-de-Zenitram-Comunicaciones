@extends('layouts.main')

@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection

@section('title', 'Panel de Ventas')

<style>
    .sales-summary {
        max-width: 350px;
        margin-bottom: 15px;
        background: linear-gradient(135deg, #10b981, #059669);
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(16, 185, 129, 0.2);
        overflow: hidden;
        position: relative;
        transition: all 0.3s ease;
    }

    .sales-summary:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 35px rgba(16, 185, 129, 0.3);
    }

    .card-content {
        padding: 24px;
        position: relative;
        z-index: 2;
    }

    .card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .title-section {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .icon-container {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        padding: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .icon {
        width: 20px;
        height: 20px;
        fill: white;
    }

    .card-title {
        color: rgba(255, 255, 255, 0.9);
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .dollar-icon {
        background: rgba(255, 255, 255, 0.1);
        padding: 4px;
    }

    .amount-section {
        margin-bottom: 20px;
    }

    .main-amount {
        font-size: 36px;
        font-weight: bold;
        color: white;
        margin-bottom: 4px;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .amount-label {
        color: rgba(255, 255, 255, 0.8);
        font-size: 14px;
    }

    .stats-section {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-top: 16px;
        border-top: 1px solid rgba(255, 255, 255, 0.2);
    }

    .growth-indicator {
        display: flex;
        align-items: center;
        gap: 4px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 20px;
        padding: 4px 12px;
    }

    .growth-icon {
        width: 12px;
        height: 12px;
        fill: white;
    }

    .growth-text {
        color: white;
        font-size: 12px;
        font-weight: 600;
    }

    .comparison-text {
        color: rgba(255, 255, 255, 0.8);
        font-size: 12px;
    }

    /* Efecto de brillo animado */
    .shine-effect {
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(
            90deg,
            transparent,
            rgba(255, 255, 255, 0.1),
            transparent
        );
        transform: skewX(-25deg);
        transition: left 0.6s ease;
    }

    .sales-summary:hover .shine-effect {
        left: 100%;
    }
</style>

@section('content')

    @include('layouts.menu')

    @include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Panel de Ventas</h1>
            <p>Aquí puedes visualizar y manejar toda la información de tus ventas</p>
        </div>
        <div class="row">
            <div class="col-lg-12">


                <div class="sales-summary">
                    <div class="shine-effect"></div>
                    <div class="card-content">

                        <!-- Cantidad principal -->
                        <div class="amount-section">
                            <p class="main-amount">$24,580.50</p>
                            <p class="amount-label">Ganancias acumuladas</p>
                        </div>

                    </div>
                </div>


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
