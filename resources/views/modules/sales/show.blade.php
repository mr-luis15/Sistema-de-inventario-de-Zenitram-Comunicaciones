@extends('layouts.main')

@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection

@section('title', 'Información de venta')


<style>

    .update-btn {
        text-decoration: none;
    }

</style>


@section('content')

    @include('layouts.menu')

    @include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Venta</h1>
            <p>Aquí puedes visualizar toda la información respecto a la venta</p>
        </div>

        <div class="row">
            <div class="col-lg-12">

                <div class="button-group-panel">

                    <a href="{{ route('sales') }}" class="update-btn">Ver todas las ventas</a>

                    {{--
                    <a class="btn btn-sm btn-success">Exportar excel</a>
                    <a class="btn btn-sm btn-danger">Exportar PDF</a>
                    --}}

                </div>

                <div class="container-invoice">
                    <div class="order-card">
                        <div class="order-header">

                            <div class="order-info">

                                <h1 class="order-title">Venta: {{ $sale->sale_number }}</h1>
                                <p class="order-subtitle">Fecha de venta: {{ $sale->created_at->format('d - m - Y') }}</p>

                            </div>

                            <div class="status-form-container">

                                {{--
                                <div id="status-invoice" class="status-badge-invoice status-{{ $sale->status }}" data-status="{{ $order->status }}">
                                    <span>{{ $order->status }}</span>
                                </div>
                                --}}


                                    {{-- 
                                    <select id="status-modal" class="status-select" required>

                                        <option value="">Cambiar estado</option>
                                        {{--
                                        <option value="pendiente" {{ $order->status === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                        <option value="aprobado" {{ $order->status === 'aprobado' ? 'selected' : '' }}>Aprobado</option>
                                        <option value="rechazado" {{ $order->status === 'rechazado' ? 'selected' : '' }}>Rechazado</option>
                                    </select>

                                     --}}
                                     <a type="button" id="btn-generate-invoice" class="update-btn-success"><i class="fas fa-file-invoice"></i> Generar comprobante</a>

                                    <a href="/orders/{{ $sale->order_id }}" type="button" id="btn-submit-modal" class="update-btn">Ver pedido</a>

                            </div>

                        </div>

                        <div class="order-content">
                            <div class="content-grid">

                                <div class="info-panel">
                                    <h2 class="panel-title">Resumen de la Venta</h2>
                                    <div class="info-grid">

                                        @php

                                        $sale->details->count() > 1 ? $number_products = 'productos' : $number_products = 'producto';

                                        @endphp

                                        <div class="info-row">
                                            <span class="info-label">FECHA DE CREACIÓN:</span>
                                            <span class="info-value">{{ $sale->created_at->format('d - m - Y') }}</span>
                                        </div>

                                        <div class="info-row">
                                            <span class="info-label">CLIENTE:</span>
                                            <span class="info-value">{{ $sale->client->name }}</span>
                                        </div>

                                        <div class="info-row">
                                            <span class="info-label">PRODUCTOS:</span>
                                            <span class="info-value">{{ $sale->details->count() . " " . $number_products }}</span>
                                        </div>

                                        <div class="info-row">
                                            <span class="info-label">TOTAL:</span>
                                            <span class="info-value total-value">${{ number_format($sale->total, 2) }}</span>
                                        </div>

                                    </div>
                                </div>


                                <div class="products-section">
                                    <div class="products-header">
                                        <h2 class="products-title">Productos de la venta</h2>
                                    </div>

                                    <table class="products-table">
                                        <thead class="table-header">
                                            <tr>
                                                <th>Producto</th>
                                                <th style="text-align: center;">Cantidad</th>
                                                <th style="text-align: right;">Precio Unit.</th>
                                                <th style="text-align: right;">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        @foreach($sale->details as $detail)

                                            <tr class="table-row">
                                                <td class="table-cell">
                                                    <div class="product-name">{{ $detail->product->name }}</div>
                                                </td>

                                                <td class="table-cell quantity-cell">
                                                    {{ $detail->quantity }}
                                                </td>

                                                <td class="table-cell price-cell">
                                                    ${{ number_format($detail->unit_price, 2) }}
                                                </td>

                                                <td class="table-cell subtotal-cell">
                                                    ${{ number_format($detail->quantity * $detail->unit_price, 2) }}
                                                </td>
                                            </tr>

                                        @endforeach

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>


    @include('layouts._partials.error-div')

    @include('modules.sales.invoice')

    @section('script')
        @vite('resources/js/modules/invoice.js')
    @endsection

@endsection

