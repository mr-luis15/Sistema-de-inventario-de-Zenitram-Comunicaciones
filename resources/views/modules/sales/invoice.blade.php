<div id="invoice-modal" class="modal-create">
    <div class="modal-content-create">

        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            @media print {
                .no-print {
                    display: none;
                }
            }

            .modal-content-create {
                padding: 0;
                border-radius: 0;
                box-shadow: none;
                border: 1px solid;
            }
        </style>


        <div class="max-w-2xl mx-auto bg-white {{-- shadow-lg rounded-lg--}} p-6">
            <div class="flex justify-between items-center border-b pb-4 mb-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Comprobante</h1>
                    <p id="sale-number" class="text-sm text-gray-500">Numero de venta: {{ $sale->sale_number }}</p>
                    {{-- <p class="text-sm text-gray-500">Folio: VTA-{{ $sale->id }}</p> --}}
                    <p id="created-at-date" class="text-sm text-gray-500">Fecha: {{ $sale->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="text-right">
                    <h2 class="text-lg font-semibold text-gray-700">ZenitraM Comunicaciones</h2>
                    {{--<p class="text-sm text-gray-500">RFC: TUEM000000XXX</p>--}}
                    <p class="text-sm text-gray-500">/* RECORDATORIO PONER DIRECIÓN */</p>
                </div>
            </div>

            <div class="mb-6">
                <h3 class="text-md font-semibold text-gray-700 mb-2">Cliente</h3>
                <p id="client-name" class="text-sm text-gray-600">{{ $sale->client->name }}</p>
                <p id="client-email" class="text-sm text-gray-500">{{ $sale->client->email }}</p>
            </div>

            <table class="w-full text-sm mb-6">
                <thead>
                    <tr class="bg-gray-200 text-gray-700 text-left">
                        <th class="p-2">Producto</th>
                        <th class="p-2">Cantidad</th>
                        <th class="p-2">Precio</th>
                        <th class="p-2">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sale->details as $detail)
                        <tr class="border-b">
                            <td id="detail-product-name" class="p-2">{{ $detail->product->name }}</td>
                            <td id="detail-quantity" class="p-2">{{ $detail->quantity }}</td>
                            <td id="detail-unit-price" class="p-2">${{ number_format($detail->unit_price, 2) }}</td>
                            <td id="detail-subtotal" class="p-2">${{ number_format($detail->quantity * $detail->unit_price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="text-right mb-6">
                {{-- <p class="text-sm text-gray-700">Subtotal: ${{ number_format($sale->subtotal, 2) }}</p> --}}
                {{-- <p class="text-sm text-gray-700">IVA: ${{ number_format($sale->tax, 2) }}</p> --}}
                <p id="sale-total" class="text-lg font-bold text-gray-800">Total: ${{ number_format($sale->total, 2) }}</p>
            </div>

            <div class="text-center text-sm text-gray-500">
            </div>

            <div class="text-center mt-4">
                <button onclick="window.print()"
                    class="no-print px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded shadow">
                    Imprimir Comprobante
                </button>

                <button id="close-invoice-modal"
                    class="no-print px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded shadow">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>


{{--
<style>
    .invoice-container {
        background: white;
        /*max-width: 800px;*/
        width: 100%;
        border-radius: 15px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        position: relative;
    }

    .invoice-header {
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        color: white;
        padding: 20px;
        position: relative;
    }

    .invoice-title {
        font-size: 2.5rem;
        font-weight: 300;
        margin-bottom: 10px;
        letter-spacing: 2px;
    }

    .invoice-subtitle-modal {
        font-size: 1rem;
        opacity: 0.9;
        font-weight: 300;
    }

    .invoice-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        padding: 10px;
        background: #f8f9fa;
    }

    .info-section {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .info-title {
        font-size: 1.2rem;
        color: #2c3e50;
        margin-bottom: 15px;
        font-weight: 600;
        border-bottom: 2px solid #3498db;
        padding-bottom: 5px;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        padding: 8px 0;
    }

    .info-label {
        font-weight: 600;
        color: #555;
    }

    .info-value {
        color: #2c3e50;
        font-weight: 500;
    }

    .products-section-invoice {
        padding: 15px;
    }

    .products-title-invoice {
        font-size: 1.5rem;
        color: #2c3e50;
        margin-bottom: 20px;
        font-weight: 600;
        text-align: center;
    }

    .products-table-invoice {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .products-table-invoice th {
        background: linear-gradient(135deg, #afb5b9 0%, #afb5b9 100%);
        color: white;
        padding: 15px;
        text-align: left;
        font-weight: 600;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .products-table-invoice td {
        padding: 15px;
        border-bottom: 1px solid #eee;
        transition: background-color 0.3s ease;
    }

    .products-table-invoice tr:hover td {
        background-color: #f8f9fa;
    }

    .products-table-invoice tr:last-child td {
        border-bottom: none;
    }

    .quantity,
    .unit-price,
    .subtotal {
        text-align: right;
        font-weight: 600;
    }

    .product-name {
        color: #2c3e50;
        font-weight: 600;
    }

    .total-section {
        background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
        padding: 30px;
        text-align: center;
    }

    .total-amount {
        color: white;
        font-size: 2.5rem;
        font-weight: 300;
        margin-bottom: 10px;
    }

    .total-label {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1.2rem;
        font-weight: 300;
        letter-spacing: 1px;
    }

    .invoice-footer {
        background: #2c3e50;
        color: white;
        padding: 20px 30px;
        text-align: center;
        font-size: 0.9rem;
        opacity: 0.9;
    }

    .currency {
        font-size: 0.8em;
        opacity: 0.8;
    }

    @media (max-width: 768px) {
        .invoice-info {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .invoice-title {
            font-size: 2rem;
        }

        .products-table {
            font-size: 0.8rem;
        }

        .products-table th,
        .products-table td {
            padding: 10px;
        }

        .total-amount {
            font-size: 2rem;
        }
    }

    .status-badge {
        display: inline-block;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .status-paid {
        background: #d4edda;
        color: #155724;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .modal-content-create {
        max-width: 1000px;
        max-height: 95%;
        padding: 20px;
    }
</style>




<div id="invoice-modal" class="modal-create">
    <div class="modal-content-create">




        <div class="invoice-container">
            <!-- Header -->
            <div class="invoice-header">
                <div class="invoice-title">RESUMEN DE VENTA</div>
            </div>

            <!-- Invoice Information -->
            <div class="invoice-info">
                <div class="info-section">
                    <div class="info-title">Información de la Venta</div>
                    <div class="info-item">
                        <span class="info-label">Número de Pedido:</span>
                        <span class="info-value">{{ $sale->order->order_number }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Número de Venta:</span>
                        <span class="info-value">{{ $sale->sale_number }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Fecha de Emisión:</span>
                        <span class="info-value">{{ $sale->order->created_at->format('d-m-Y') }}</span>
                    </div>
                </div>

                <div class="info-section">
                    <div class="info-title">Información del Cliente</div>
                    <div class="info-item">
                        <span class="info-label">ID Cliente:</span>
                        <span class="info-value">{{ $sale->client->id }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Nombre:</span>
                        <span class="info-value">{{ $sale->client->name }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Método de Pago:</span>
                        <span class="info-value">{{ $sale->payment_method ?? 'Efectivo' }}</span>
                    </div>
                </div>
            </div>

            <!-- Products Section -->
            <div class="products-section-invoice">
                <table class="products-table-invoice">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio Unitario</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($sale->details as $details)
                            <tr>
                                <td class="product-name">{{ $details->product->name }}</td>
                                <td class="quantity">{{ $details->quantity }}</td>
                                <td class="unit-price">${{ $details->unit_price }}</td>
                                <td class="subtotal">${{ $details->subtotal }}</td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

            <!-- Total Section -->
            <div class="total-section">
                <div class="total-amount">${{ number_format($sale->total, 2) }} <span class="currency">MXN</span></div>
            </div>

        </div>

    </div>
</div>
--}}
