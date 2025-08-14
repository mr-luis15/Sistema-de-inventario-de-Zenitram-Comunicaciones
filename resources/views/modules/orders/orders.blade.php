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

                {{-- Formulario para filtrar tados --}}

                <form method="GET" action="{{ route('orders') }}" class="mb-3">
                    <div class="row g-2 align-items-center">

                        <div class="col-auto">
                            <input style="width: 300px" type="text" name="search" class="form-control"
                                placeholder="Buscar por número de pedido" value="{{ request('search') }}">
                        </div>


                        <div class="col-auto">
                            <select name="client" class="form-select">
                                <option value="">Todos los clientes</option>

                                @foreach ($clients as $client)

                                    <option value="{{ $client->id }}"
                                        {{ request('client') == $client->id ? 'selected' : '' }}>
                                        {{ $client->name }}
                                    </option>

                                @endforeach

                            </select>
                        </div>

                        <div class="col-auto">
                            <select name="status" class="form-select">
                                <option value="">Todos los estatus</option>

                                <option value="aprobado" {{ request('status') == 'aprobado' ? 'selected' : '' }}>
                                    aprobado
                                </option>

                                <option value="pendiente" {{ request('status') == 'pendiente' ? 'selected' : '' }}>
                                    pendiente
                                </option>

                                <option value="rechazado" {{ request('status') == 'rechazado' ? 'selected' : '' }}>
                                    rechazado
                                </option>

                            </select>
                        </div>

                        <div class="col-auto">
                            <button type="submit" class="update-btn">
                                <i class="fas fa-search"></i> Filtrar
                            </button>
                            <button type="button" id="clear-search" class="update-btn-gray">
                                <i class="fas fa-undo"></i> Limpiar
                            </button>
                        </div>

                    </div>
                </form>

                <div class="data-table">
                    <div class="data-table-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Pedidos registradas</h3>
                        <div>

                            <a type="button" class="update-btn" href="{{ route('orders.create') }}">
                                Registrar nuevo pedido
                            </a>

                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="ordersTable">
                            <thead>
                                <tr>
                                    <th>Número de pedido</th>
                                    <th>Cliente</th>
                                    <th>Fecha de creación</th>
                                    <th>Fecha de aceptación</th>
                                    <th>Total</th>
                                    <th>Estatus</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($orders as $order)
                                    @php

                                        $created_at = $order->created_at->format('d/m/Y H:i');
                                        $accepted_at = optional($order->accepted_at)->format('d/m/Y H:i') ?? 'No aprobada';
                                        $order->total = number_format($order->total, 2);

                                    @endphp

                                    <tr id='row-order-{{ $order->id }}'>
                                        <td>{{ $order->order_number }}</td>
                                        <td>{{ $order->client->name }}</td>
                                        <td>{{ $created_at }}</td>
                                        <td>{{ $accepted_at }}</td>
                                        <td>${{ $order->total }}</td>
                                        <x-status>{{ $order->status }}</x-status>
                                        <td>
                                            <div class="button-group">

                                                <a class="action-btn btn btn-sm btn-outline-primary"
                                                    href="{{ route('order', ['order' => $order->id]) }}">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                <button class="action-btn btn btn-sm btn-outline-success edit-button"
                                                    data-status="{{ $order->status }}" data-id="{{ $order->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                {{--
                                                <button class="action-btn btn btn-sm btn-outline-danger delete-button"
                                                    data-status="{{ $order->status }}" data-id="{{ $order->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                                --}}
                                                
                                            </div>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td id="tag-element-none" class="text-center text-muted fst-italic" colspan="7">
                                            <i class="fas fa-info-circle me-2"></i> No se han encontrado pedidos.
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>

                        {{ $orders->links() }}

                    </div>
                </div>
            </div>
        </div>
    </div>


    @section('script')
        @vite('resources/js/modules/orders/orders.js')
    @endsection


@endsection
