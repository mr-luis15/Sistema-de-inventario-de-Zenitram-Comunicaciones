@extends('layouts.main')


@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection


@section('title', 'Panel de Pedidos')


@section('content')

    @include('layouts.menu')

    @include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Panel de Pedidos</h1>
            <p>Aquí puedes visualizar y manejar toda la información de tus pedidos</p>
        </div>
        <div class="row">
            <div class="col-lg-12">

                <div class="data-table">
                    <div class="data-table-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Pedidos registradas</h3>

                        <div>

                            <a type="button" class="btn btn-sm btn-primary" href="{{ route('orders.create') }}">
                                <i class="fas fa-user-plus"></i> Agregar nuevo pedido
                            </a>

                        </div>

                    </div>


                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="saleTable">
                            <thead>
                            <tr>
                                <th>Número de pedido</th>
                                <th>Cliente</th>
                                <th>Fecha de creación</th>
                                <th>Fecha de aceptación</th>
                                <th>Estatus</th>
                                <th>Total</th>
                                <th>Acciones</th>
                            </tr>
                            </thead>
                            <tbody>

                            @forelse ($orders as $order)

                                <tr id="row-orderTable-{{ $order->id }}">

                                    <td>{{ $order->order_number }}</td>
                                    <td>{{ $order->client->name }}</td>
                                    <td>{{ $order->created_at->format('d-m-Y') }}</td>
                                    <td>{{ optional($order->accepted_at)->format('d-m-Y') ?? 'No aceptado aún'}}</td>
                                    <x-status>{{ $order->status }}</x-status>
                                    <td>${{ $order->total }}</td>
                                    <td>
                                        <div class="button-group">

                                            <a href="/orders/{{$order->id}}" class="action-btn btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <button class="action-btn btn btn-sm btn-outline-success" data-action="edit"
                                                    data-id="{{ $order->id }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="action-btn btn btn-sm btn-outline-danger" data-action="delete"
                                                    data-id="{{ $order->id }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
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

                        {{ $orders->links()  }}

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
