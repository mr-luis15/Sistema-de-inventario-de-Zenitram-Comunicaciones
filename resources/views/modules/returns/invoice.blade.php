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
                    <h1 class="text-2xl font-bold text-gray-800">Comprobante de devolución</h1>
                    <p id="sale-number" class="text-sm text-gray-500">Número de devolución: {{ $return->return_number }}</p>
                    {{-- <p class="text-sm text-gray-500">Folio: VTA-{{ $sale->id }}</p> --}}
                    <p id="created-at-date" class="text-sm text-gray-500">Fecha: {{ $return->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="text-right">
                    <h2 class="text-lg font-semibold text-gray-700">ZenitraM Comunicaciones</h2>
                    {{--<p class="text-sm text-gray-500">RFC: TUEM000000XXX</p>--}}
                    <p class="text-sm text-gray-500">José E. Solis N. 5</p>
                </div>
            </div>

            <div class="mb-6">
                <h3 class="text-md font-semibold text-gray-700 mb-2">Cliente</h3>
                <p id="client-name" class="text-sm text-gray-600">{{ $return->sale->client->name }}</p>
                <p id="client-email" class="text-sm text-gray-500">{{ $return->sale->client->email }}</p>
            </div>

            <table class="w-full text-sm mb-6">
                <thead>
                    <tr class="bg-gray-200 text-gray-700 text-left">
                        <th class="p-2">Producto</th>
                        <th class="p-2">Cantidad devuelta</th>
                        <th class="p-2">Precio</th>
                        <th class="p-2">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($return->details as $detail)
                        <tr class="border-b">
                            <td id="detail-product-name" class="p-2">{{ $detail->saleDetail->product->name }}</td>
                            <td id="detail-quantity" class="p-2">{{ $detail->quantity_returned }}</td>
                            <td id="detail-unit-price" class="p-2">${{ number_format($detail->unit_price, 2) }}</td>
                            <td id="detail-subtotal" class="p-2">${{ number_format($detail->quantity * $detail->unit_price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="text-right mb-6">
                {{-- <p class="text-sm text-gray-700">Subtotal: ${{ number_format($sale->subtotal, 2) }}</p> --}}
                {{-- <p class="text-sm text-gray-700">IVA: ${{ number_format($sale->tax, 2) }}</p> --}}
                <p id="sale-total" class="text-lg font-bold text-gray-800">Total: ${{ number_format($return->total, 2) }}</p>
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
