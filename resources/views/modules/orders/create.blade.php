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
            <h1>Agregar nuevo pedido</h1>
            <p>Aquí puedes visualizar y manejar toda la información de tus ventas</p>
        </div>

        <div class="row">

            <div class="container-create">
                <form id="ventaForm">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="client">Escoger un cliente</label>
                            <select id="client" name="client" required>
                                <option value="">Seleccione un cliente</option>
                                <!-- Clientes se cargarán dinámicamente -->
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="pay-method">Método de pago</label>
                            <select id="pay-method" name="pay-method" required>
                                <option value="efectivo">Efectivo</option>
                            </select>
                        </div>
                    </div>

                    <hr>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Escoger productos</label>

                            <button type="button" id="add-product" class="btn-form btn-primary">
                                Agregar Producto
                            </button>

                            <div class="productos-agregados" id="added-products">
                                <!-- Productos agregados aparecerán aquí -->
                                <label>Productos agregados</label>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Total a pagar</label>
                            <input id="total-pay" type="number" value="0" disabled>
                        </div>

                        <div class="form-group">

                        </div>
                    </div>


                    <div class="form-row" style="display: flex; flex-direction: row-reverse";>
                        <a href="{{ route('orders') }}" class="btn-form btn-secondary">Cancelar</a>
                        <button type="button" class="btn-form btn-primary" id="btn-submit-form"><i class="fas fa-plus"></i> Guardar venta</button>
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
                        <button type="button" id="btn-close-modal" class="btn btn-outline-danger btn-modal-product">
                            Cancelar
                        </button>

                        <button type="button" id="add-product-btn" class="btn btn-outline-primary btn-modal-product">
                            Agregar a la venta
                        </button>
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
