@extends('layouts.main')


@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
    <style>
        .quantity-container {
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            border-radius: 0px;
            overflow: hidden;
            width: fit-content;
            background: white;
            padding: 0px 0px;
        }

        .quantity-btn {
            background: #849eb9;
            border: none;
            width: 30px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #6c757d;
            transition: all 0.2s ease;
            font-size: 14px;
            padding: 10px;
            color: white;
        }

        .quantity-btn:hover {
            background: #e9ecef;
            color: #495057;
        }

        .quantity-btn:active {
            background: #dee2e6;
        }

        .quantity-input {
            border: none;
            width: 50px;
            height: 35px;
            text-align: center;
            font-size: 14px;
            font-weight: 500;
            color: #495057;
            outline: none;
            background: white;
            border-radius: 0px;
        }

        /* Ocultar los controles nativos del input number */
        .quantity-input::-webkit-outer-spin-button,
        .quantity-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .form-group .label-return,
        .row .label-return {
            font-size: 20px;
        }
    </style>
@endsection


@section('title', 'Registrar devolución')


@section('content')

    @include('layouts.menu')

    @include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Registrar una devolución</h1>
            <p>Busca una venta y modifica los datos para registrar una devolución</p>
        </div>



        {{-- Formulario para filtrar tados --}}

        <div class="row">

            <div class="container-create">
                <form id="ventaForm">

                    <div class="form-row">

                        <form method="GET" action="" class="mb-3">
                            <div class="row g-2 align-items-center">
                                <div class="col-auto">
                                    <label class="label-return" for="">Buscar venta: </label>
                                    <input style="width: 300px" type="text" name="number_sale" class="form-control"
                                        placeholder="Ejemplo: VEN-000001"
                                        value="{{ !is_null($saleSelected) ? $saleSelected->sale_number : '' }}">
                                </div>
                            </div>


                            <div class="col-auto">
                                <button type="submit" class="update-btn">
                                    <i class="fas fa-search"></i> Buscar venta
                                </button>
                                <button type="button" id="clear-search" class="update-btn-gray">
                                    <i class="fas fa-undo"></i> Limpiar
                                </button>
                            </div>

                        </form>
                    </div>

                    @if (!is_null($saleSelected))
                        <div class="form-row">
                            <div class="form-group">
                                <div class="productos-agregados" id="added-products">

                                    <label class="label-return">Productos de la venta: </label>
                                    <p>Seleciona con los controles el número de productos que quieres devolver</p>

                                    @foreach ($saleSelected->details as $detail)
                                        <div class="producto-item" id="product-item-{{ $detail->product_id }}">
                                            <div class="producto-info">

                                                <div class="producto-nombre">{{ $detail->product->name }}</div>
                                                <div class="producto-detalle">
                                                    Cantidad: {{ $detail->quantity }}
                                                </div>

                                            </div>

                                            <div class="quantity-container">
                                                <button type="button" class="quantity-btn"
                                                    onclick="decrementValue('input-{{ $detail->product_id }}')">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <input data-id="{{ $detail->product_id }}" data-price="{{ $detail->unit_price }}" type="number"
                                                    id="input-{{ $detail->product_id }}"
                                                    class="quantity-input increment-input" value="0" min="0"
                                                    max="{{ $detail->quantity }}">
                                                <button type="button" class="quantity-btn"
                                                    onclick="incrementValue('input-{{ $detail->product_id }}')">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="form-group">
                            <label>Razón de la devolución: </label>
                            <textarea name="reason" id="reason-input" cols="10" rows="5" placeholder="Escriba las razones de la devolución"></textarea>
                        </div>

                        <hr>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Total a devolver: </label>
                                <input id="total-return" type="number" value="0.00" disabled>
                            </div>

                            <div class="form-group">

                            </div>
                        </div>


                        <div class="form-row" style="display: flex; flex-direction: row-reverse";>
                            <a href="{{ route('returns') }}" class="update-btn-danger">Cancelar</a>
                            <button type="button" class="update-btn" id="btn-submit-form"><i class="fas fa-plus"></i>
                                Registrar devolución</button>
                        </div>

                    @endif


                </form>
            </div>

        </div>
    </div>

    @if (!is_null($saleSelected))
        
        <script>
            const sale_id = {{ $saleSelected->id }}
        </script>
        
    @endif

@section('script')
    @vite('resources/js/modules/returns/create-return.js')
@endsection


@endsection
