@extends('layouts.main')

@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection

@section('title', 'Información de devolución')


@section('content')

    @include('layouts.menu')

    @include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Devolución</h1>
            <p>Aquí puedes visualizar toda la información respecto a la devolución</p>
        </div>

        <div class="row">
            <div class="col-lg-12">

                <div class="button-group-panel">

                    <a href="{{ route('returns') }}" class="update-btn">Ver todas las devoluciones</a>

                </div>

                <div class="container-invoice">
                    <div class="order-card">
                        <div class="order-header">

                            <div class="order-info">

                                <h1 class="order-title">Devolución: {{ $return->return_number }}</h1>
                                <p class="order-subtitle">Fecha de devolución:
                                    {{ $return->created_at->format('d/m/Y H:i') }}</p>
                                @if ($return->sale)
                                    <p class="order-subtitle">Venta original: {{ $return->sale->sale_number }}</p>
                                @endif

                            </div>

                            <div class="status-form-container">

                                @switch($return->status)
                                
                                    @case('aprobado')

                                        <button class="update-btn-success" id="show-invoice-btn">Imprimir comprobante de devolución</button>

                                        {{--
                                        @if ($return->approved_at)
                                            <p class="text-muted small">Aprobado el: {{ $return->approved_at->format('d/m/Y H:i') }}
                                            </p>
                                        @endif

                                        @if ($return->approved_by)
                                            <p class="text-muted small">Aprobado por: {{ $return->approvedBy->name ?? 'N/A' }}</p>
                                        @endif
                                        --}}
                                    @break
                                    

                                    @case('pendiente')
                                        <form class="status-form">
                                            @csrf
                                            <select id="return-status-select" class="status-select" required>

                                                <option value="">Cambiar estado</option>

                                                <option value="pendiente" {{ $return->status === 'pendiente' ? 'selected' : '' }}>Pendiente</option>

                                                <option value="aprobado" {{ $return->status === 'aprobado' ? 'selected' : '' }}>Aprobar</option>

                                                <option value="rechazado" {{ $return->status === 'rechazado' ? 'selected' : '' }}>Rechazar</option>
                                            </select>

                                            <a type="button" id="btn-change-status" class="update-btn">Cambiar estado</a>

                                        </form>

                                    @default
                                @endswitch

                                <div id="status-invoice" class="status-badge-invoice status-{{ $return->status }}"
                                    data-status="{{ $return->status }}">
                                    <span>{{ $return->status }}</span>
                                </div>

                            </div>

                        </div>

                        <div class="order-content">
                            <div class="content-grid">

                                <div class="info-panel">
                                    <h2 class="panel-title">Resumen de la Devolución</h2>
                                    <div class="info-grid">

                                        @php

                                            $return->details->count() > 1
                                                ? ($number_products = 'productos')
                                                : ($number_products = 'producto');

                                        @endphp

                                        <div class="info-row">
                                            <span class="info-label">Fecha de devolución:</span>
                                            <span class="info-value">{{ $return->created_at->format('d/m/Y') }}</span>
                                        </div>

                                        <div class="info-row">
                                            <span class="info-label">Nombre del cliente:</span>
                                            <span class="info-value">{{ $return->client->name }}</span>
                                        </div>

                                        @if ($return->sale)

                                            <div class="info-row">
                                                <span class="info-label">Venta relacionada:</span>
                                                <span class="info-value">
                                                    <a href="{{ route('sale', ['sale' => $return->sale->id]) }}"
                                                        class="text-primary">
                                                        {{ $return->sale->sale_number }}
                                                    </a>
                                                </span>
                                            </div>

                                        @endif

                                        <div class="info-row">
                                            <span class="info-label">Total a devolver:</span>
                                            <span
                                                class="info-value total-value">${{ number_format($return->total, 2) }}</span>
                                        </div>

                                    </div>
                                </div>

                                <div class="products-section">

                                    <div class="products-header">
                                        <h2 class="products-title">Productos de la Devolución</h2>
                                    </div>

                                    <table class="products-table">

                                        <thead class="table-header">

                                            <tr>
                                                <th>Producto</th>
                                                <th style="text-align: center;">Cantidad Devuelta</th>
                                                <th style="text-align: right;">Precio Unit.</th>
                                                <th style="text-align: right;">Subtotal</th>
                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach ($return->details as $detail)

                                                <tr class="table-row">
                                                    <td class="table-cell">
                                                        <div class="product-name">
                                                            {{ $detail->product->name ?? 'Producto eliminado' }}</div>
                                                    </td>

                                                    <td class="table-cell quantity-cell">
                                                        {{ $detail->quantity_returned }}
                                                    </td>

                                                    <td class="table-cell price-cell">
                                                        ${{ number_format($detail->unit_price, 2) }}
                                                    </td>

                                                    <td class="table-cell subtotal-cell">
                                                        ${{ number_format($detail->subtotal, 2) }}
                                                    </td>
                                                </tr>

                                            @endforeach

                                        </tbody>
                                    </table>
                                </div>

                                <!-- Sección del motivo que se extiende por todo el ancho -->
                                @if ($return->reason)

                                    <div class="reason-section">
                                        <h3 class="reason-title">Motivo de la Devolución</h3>
                                        <div class="reason-content">
                                            {{ $return->reason }}
                                        </div>
                                    </div>

                                @endif

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <script>
            const returnStatus = @json($return->status);
            const idReturn = @json($return->id);
        </script>

        @include('modules.returns.invoice')

        @section('script')
            @vite('resources/js/modules/returns/show-return.js')
        @endsection

    @endsection
