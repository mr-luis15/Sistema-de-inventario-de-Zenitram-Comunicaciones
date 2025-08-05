@extends('layouts.main')

@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection

@section('title', 'Panel de Ventas')



<style>
    /* Contenedor principal con diseño moderno */
    .container {
        max-width: 900px;
        margin: 0 auto;
        background: linear-gradient(145deg, #ffffff, #f8fafc);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08), 0 8px 16px rgba(0, 0, 0, 0.06);
        padding: 40px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        position: relative;
        overflow: hidden;
    }

    /* Efecto de brillo sutil en el contenedor */
    .container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.3), transparent);
    }

    /* Grupos de formulario con espaciado elegante */
    .form-group {
        margin-bottom: 28px;
        position: relative;
    }

    /* Estilo elegante para las etiquetas */
    label {
        display: block;
        margin-bottom: 12px;
        font-weight: 600;
        color: #374151;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        position: relative;
    }

    /* Efecto decorativo en las etiquetas */
    label::after {
        content: '';
        position: absolute;
        bottom: -4px;
        left: 0;
        width: 30px;
        height: 2px;
        background: linear-gradient(90deg, #3b82f6, #8b5cf6);
        border-radius: 2px;
    }

    /* Inputs y selects con diseño moderno */
    select, input {
        width: 100%;
        padding: 16px 20px;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 16px;
        background: rgba(255, 255, 255, 0.8);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        backdrop-filter: blur(5px);
        color: #374151;
        font-weight: 500;
    }

    select:focus, input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        background: rgba(255, 255, 255, 0.95);
        transform: translateY(-1px);
    }

    /* Inputs deshabilitados */
    input:disabled {
        background: linear-gradient(135deg, #f9fafb, #f3f4f6);
        color: #6b7280;
        border-color: #e5e7eb;
        cursor: not-allowed;
    }

    /* Botones base con diseño moderno */
    .btn {
        padding: 14px 28px;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        margin-right: 12px;
        margin-bottom: 8px;
        color: white;
    }

    /* Efecto de ondas en botones */
    .btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transition: width 0.6s, height 0.6s;
        transform: translate(-50%, -50%);
    }

    .btn:active::before {
        width: 300px;
        height: 300px;
    }

    /* Botón primario elegante */
    .btn-primary, .btn-outline-primary {
        background: linear-gradient(135deg, #3b82f6, #6366f1);
        color: white;
        box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
    }

    .btn-primary:hover, .btn-outline-primary:hover {
        background: linear-gradient(135deg, #2563eb, #4f46e5);
        box-shadow: 0 12px 28px rgba(59, 130, 246, 0.4);
        transform: translateY(-2px);
    }

    /* Botón secundario elegante */
    .btn-secondary, .btn-outline-secondary {
        background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        color: #475569;
        border: 2px solid #e2e8f0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .btn-secondary:hover, .btn-outline-secondary:hover {
        background: linear-gradient(135deg, #e2e8f0, #cbd5e1);
        color: #334155;
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    /* Botón de peligro */
    .btn-danger {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3);
    }

    .btn-danger:hover {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        box-shadow: 0 12px 28px rgba(239, 68, 68, 0.4);
        transform: translateY(-2px);
    }

    /* Sección de productos agregados */
    .productos-agregados {
        margin-top: 30px;
        border-top: 2px solid #e5e7eb;
        padding-top: 30px;
        position: relative;
    }

    .productos-agregados::before {
        content: 'PRODUCTOS SELECCIONADOS';
        position: absolute;
        top: -12px;
        left: 20px;
        background: linear-gradient(135deg, #ffffff, #f8fafc);
        padding: 0 16px;
        font-size: 12px;
        font-weight: 700;
        color: #6b7280;
        letter-spacing: 1px;
    }

    /* Items de productos con diseño de tarjetas */
    .producto-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px;
        background: linear-gradient(135deg, #f8fafc, #ffffff);
        border-radius: 16px;
        margin-bottom: 16px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .producto-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    }

    .producto-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        border-color: #cbd5e1;
    }

    /* Información del producto */
    .producto-info {
        flex: 1;
    }

    .producto-nombre {
        font-weight: 700;
        color: #1f2937;
        font-size: 16px;
        margin-bottom: 4px;
    }

    .producto-detalle {
        color: #6b7280;
        font-size: 14px;
        font-weight: 500;
    }

    /* Botones de modal */
    .btn-modal-product {
        margin-top: 24px;
        min-width: 140px;
    }

    /* Modal con diseño moderno */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(8px);
        z-index: 1000;
        align-items: center;
        justify-content: center;
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* Contenido del modal */
    .modal-content {
        background: linear-gradient(145deg, #ffffff, #f8fafc);
        padding: 40px;
        border-radius: 24px;
        width: 90%;
        max-width: 550px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(20px);
        position: relative;
        animation: slideUp 0.3s ease;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Header del modal */
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #e5e7eb;
    }

    .modal-header h2 {
        color: #1f2937;
        font-size: 24px;
        font-weight: 700;
        margin: 0;
    }

    /* Botón de cerrar modal */
    .close-modal {
        font-size: 28px;
        cursor: pointer;
        color: #6b7280;
        transition: all 0.3s ease;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(0, 0, 0, 0.05);
    }

    .close-modal:hover {
        color: #ef4444;
        background: rgba(239, 68, 68, 0.1);
        transform: rotate(90deg);
    }

    /* Contenedor de cantidad */
    .cantidad-container {
        display: flex;
        align-items: center;
        margin-top: 20px;
        gap: 16px;
    }

    .cantidad-container label {
        margin-right: 0;
        margin-bottom: 0;
        min-width: 80px;
    }

    .cantidad-container input {
        width: 120px;
        text-align: center;
    }

    /* Form rows para mejor alineación */
    .form-row {
        display: flex;
        gap: 20px;
        align-items: end;
    }

    .form-row .form-group {
        flex: 1;
    }

    /* Efectos especiales para iconos */
    .btn i {
        transition: transform 0.3s ease;
    }

    .btn:hover i {
        transform: scale(1.1);
    }

    /* Mejoras responsivas */
    @media (max-width: 768px) {
        .container {
            margin: 10px;
            padding: 20px;
            border-radius: 16px;
        }

        .form-row {
            flex-direction: column;
        }

        .modal-content {
            width: 95%;
            padding: 20px;
        }
    }

    /* Animación sutil para elementos que aparecen */
    .form-group, .producto-item {
        animation: slideInUp 0.5s ease forwards;
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>


@section('content')

    @include('layouts.menu')

    @include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Agregar nueva venta</h1>
            <p>Aquí puedes visualizar y manejar toda la información de tus ventas</p>
        </div>

        <div class="row">

            <div class="container">
                <form id="ventaForm">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="client">Escoger un cliente</label>
                            <select id="client" name="client" required>
                                <option value="">Seleccione un cliente...</option>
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


                    <div class="form-row">
                        <div class="form-group">
                            <label>Escoger productos</label>

                            <button type="button" id="add-product" class="btn btn-primary">
                                Agregar Producto
                            </button>

                            <div class="productos-agregados" id="added-products">
                                <!-- Productos agregados aparecerán aquí -->
                            </div>
                        </div>
                    </div>


                    <div class="form-row">
                        <div class="form-group">
                            <label>Total a pagar</label>
                            <input id="total-pay" type="number" value="0" disabled>
                        </div>

                        <div class="form-group">

                        </div>
                    </div>


                    <div class="form-row" style="display: flex; flex-direction: row-reverse";>
                        <a href="{{ route('sales') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="button" class="btn btn-primary" id="btn-submit-form"><i class="fas fa-plus"></i> Guardar venta</button>
                    </div>

                </form>
            </div>

            <!-- Modal para selección de productos -->
            <div id="add-product-modal" class="modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2>Seleccionar Producto</h2>
                    </div>

                    <div class="form-group">
                        <label for="productoSelect">Producto</label>
                        <select id="product-select">
                            <option value="">Seleccione un producto...</option>
                            <!-- Productos se cargarán dinámicamente -->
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
                        <button type="button" id="btn-close-modal" class="btn btn-danger btn-modal-product">
                            Cancelar
                        </button>

                        <button type="button" id="add-product-btn" class="btn btn-primary btn-modal-product">
                            Agregar a la venta
                        </button>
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
