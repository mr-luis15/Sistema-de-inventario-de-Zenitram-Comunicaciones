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
            <h1>Panel de Ventas</h1>
            <p>Aquí puedes visualizar y manejar toda la información de tus ventas</p>
        </div>
        <div class="row">
            <div class="col-lg-12">

                <div class="data-table">
                    <div class="data-table-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Ventas registradas</h3>
                        <div>

                            <div class="summary-container">
                                <div class="card-summary">
                                    <div class="summary-content">
                                        <h2 class="summary-title">Total Ganancias</h2>
                                        <p class="summary-amount">{{ '$' . number_format($total_profits_generated, 2) }}</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>


                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="saleTable">
                            <thead>
                                <tr>
                                    <th>Número de venta</th>
                                    <th>Cliente</th>
                                    <th>Fecha de venta</th>
                                    <th>Método de pago</th>
                                    <th>Total</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse ($sales as $sale)
                                    <tr>
                                        <td>{{ $sale->sale_number }}</td>
                                        <td>{{ $sale->client->name }}</td>
                                        <td>{{ $sale->created_at->format('d - M - Y') }}</td>
                                        <td>{{ $sale->payment_method ?? 'Efectivo' }}</td>
                                        <td>${{ number_format($sale->total, 2) }}</td>
                                        <td>
                                            <div class="button-group">

                                                <a style="width: 100px" class="update-btn"
                                                    href="{{ route('sale', ['sale' => $sale->id]) }}">
                                                    {{-- <i class="fas fa-eye"></i> --}}
                                                    Ver venta
                                                </a>

                                                {{--
                                                <a class="action-btn btn btn-sm btn-outline-success"
                                                    href="#">
                                                    <i class="fas fa-envelope"></i>
                                                </a>
                                                --}}

                                            </div>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td id="tag-element-none" class="text-center text-muted fst-italic" colspan="7">
                                            <i class="fas fa-info-circle me-2"></i> No hay pedidos registradas aún.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>
                        </table>

                        {{ $sales->links() }}

                    </div>
                </div>
            </div>
        </div>
    </div>



    {{--@include('modules.sales.sales')--}}

    @section('script')
        @vite('resources/js/modules/sales.js')
    @endsection


@endsection




{{-- 
@extends('layouts.main')


@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection


@section('title', 'Panel de Ventas')


<style>
    .summary-container {
        display: flex;
        flex-direction: row-reverse;
        margin-bottom: 10px;
    }

    .card-summary {
        display: flex;
        align-items: center;
        gap: 16px;
        background: #f1f5f9;
        padding: 20px 24px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        max-width: 350px;
        transition: transform 0.3s ease;
        border-left: 6px solid #10b981;
        /* verde esmeralda */
    }

    .card-summary:hover {
        transform: translateY(-4px);
    }

    .summary-icon {
        font-size: 2.5rem;
        background-color: #10b981;
        color: white;
        padding: 12px;
        border-radius: 50%;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .summary-content {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .summary-title {
        margin: 0;
        font-size: 1.1rem;
        color: #334155;
        font-weight: 600;
    }

    .summary-amount {
        margin: 4px 0 0;
        font-size: 1.8rem;
        color: #0f172a;
        font-weight: bold;
    }
</style>


@section('content')

    @include('layouts.menu')

    @include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Panel de Ventas</h1>
            <p>Aquí puedes visualizar y manejar toda la información de tus pedidos</p>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="summary-container">
                    <div class="card-summary">
                        <div class="summary-icon">
                        </div>
                        <div class="summary-content">
                            <h2 class="summary-title">Total Ganancias</h2>
                            <p class="summary-amount">{{ '$' . number_format($total_profits_generated, 2) }}</p>
                        </div>
                    </div>
                </div>

                <div class="data-table">
                    <div class="data-table-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Pedidos registradas</h3>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="saleTable">
                            <thead>
                                <tr>
                                    <th>Número de venta</th>
                                    <th>Cliente</th>
                                    <th>Fecha de venta</th>
                                    <th>Total</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse ($sales as $sale)
                                    @php

                                        $created_at = $sale->created_at->format('d-m-Y');
                                        $total = '$' . number_format($sale->total, 2);
                                        $sale_route = '/sales/' . $sale->id;

                                    @endphp

                                    <tr>
                                        <td>{{ $sale->sale_number }}</td>
                                        <td>{{ $sale->client->name }}</td>
                                        <td>{{ $created_at }}</td>
                                        <td>{{ $total }}</td>
                                        <td>
                                            <div class="button-group">
                                                <a class="action-btn btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                <a class="btn btn-sm btn-outline-primary"
                                                    href="{{ route('sale', ['sale' => $sale->id]) }}">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                <a class="btn btn-sm btn-outline-success" data-action="edit"
                                                    data-id="{{ $sale->id }}">
                                                    <i class="fas fa-file-invoice"></i>
                                                </a>

                                            </div>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td id="tag-element-none" class="text-center text-muted fst-italic" colspan="7">
                                            <i class="fas fa-info-circle me-2"></i> No hay pedidos registradas aún.
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>

                        {{ $sales->links() }}

                    </div>
                </div>
            </div>
        </div>
    </div>


    @include('layouts._partials.error-div')

    @section('script')
        @vite('resources/js/modules/create-orders.js')
    @endsection


@endsection

--}}
