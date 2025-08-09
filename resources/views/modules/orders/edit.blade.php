@extends('layouts.main')


@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection


@section('title', 'Modificar pedido')

<style>
    .btn {
        margin-left: 5px;
        margin-bottom: 0;
    }
</style>

@section('content')

    @include('layouts.menu')

    @include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Editar pedido</h1>
            <p>Aquí puedes visualizar la información del pedido que quieres editar</p>
        </div>

        <div class="row">

            <div class="container-create">
                <form id="ventaForm">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="client">Escoger un cliente</label>
                            <select id="client" name="client" required>
                                <option value="{{ $order->client->id }}">{{ $order->client->name }}</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="pay-method">Método de pago</label>
                            <select id="pay-method" name="pay-method" required>
                                <option value="efectivo">Efectivo</option>
                            </select>

                            <input type="hidden" id="order-id" value="{{ $order->id }}">
                        </div>
                    </div>

                    <hr>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Escoger productos</label>

                            <button type="button" id="open-modal-btn" class="update-btn">
                                Agregar Producto
                            </button>

                            <div class="productos-agregados" id="added-products">
                                <label>Productos agregados</label>
                                <div class="added-products">
                                </div>

                                @php
                                    $products = [];
                                @endphp

                                @foreach ($order->details as $detail)
                                    <div class="producto-item" id="product-item-{{ $detail->product_id }}">
                                        <div class="producto-info">

                                            <div class="producto-nombre">{{ $detail->product->name }}</div>
                                            <div class="producto-detalle">
                                                {{ $detail->quantity . ' x ' . '$' . $detail->unit_price . ' = ' . '$' . $detail->subtotal }}
                                            </div>

                                        </div>

                                        {{--
                                        <button class="btn btn-outline-success update-product" type="button"
                                            data-subtotal="{{ $detail->subtotal }}" data-id="{{ $detail->product_id }}">
                                            <i class="far fa-edit"></i>
                                        </button>
                                        --}}

                                        <button class="btn btn-outline-danger delete-product" type="button"
                                            data-subtotal="{{ $detail->subtotal }}" data-id="{{ $detail->product_id }}">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </div>

                                    @php
                                        $products[] = [
                                            'id' => $detail->product_id,
                                            'quantity' => $detail->quantity
                                        ];
                                    @endphp

                                @endforeach


                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Total a pagar</label>
                            <input id="total-pay" type="number" value="{{ $order->total }}" disabled>
                        </div>

                        <div class="form-group">

                        </div>
                    </div>


                    <div class="form-row" style="display: flex; flex-direction: row-reverse";>
                        <a href="{{ route('orders') }}" class="update-btn-gray">Cancelar</a>
                        <button type="button" class="update-btn" id="btn-edit-order"><i class="fas fa-plus"></i> Modificar
                            pedido</button>
                    </div>

                </form>
            </div>

            <!-- Modal para selección de productos -->
            <div id="add-product-modal" class="modal-create">
                <div class="modal-content-create">
                    <div class="modal-header-create">
                        <h2>Seleccionar Producto</h2>
                    </div>

                    <div class="form-group">
                        <label for="productoSelect">Producto</label>
                        <select id="product-select">
                            <option value="">Seleccione un producto</option>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="quantity-product">Cantidad:</label>
                            <input type="number" id="quantity-product" placeholder="Stock disponible: ">
                        </div>

                        <div class="form-group">
                            <label for="price-product">Precio del producto:</label>
                            <input type="number" id="price-product" min="1" value="0">
                        </div>
                    </div>

                    <div class="form-row">
                        <button type="button" id="close-modal-btn" class="update-btn-danger btn-modal-product">
                            Cancelar
                        </button>

                        <button type="button" id="add-product-btn" class="update-btn btn-modal-product">
                            Agregar al pedido
                        </button>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <script>

        let productsSelected = @json($products);

    </script>


    @include('layouts._partials.error-div')

@section('script')
    @vite('resources/js/modules/orders/edit-order.js')
@endsection


@endsection
