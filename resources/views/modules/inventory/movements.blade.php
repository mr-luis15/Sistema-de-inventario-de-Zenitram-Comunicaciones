@extends('layouts.main')

@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection

@section('title', 'Movimientos de inventario')

@section('content')

    @include('layouts.menu')

    @include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Movimientos de inventario</h1>
            <p>Aquí puedes visualizar y manejar toda la información del flujo del inventario</p>
        </div>
        <div class="row">
            <div class="col-lg-12">

                <form method="GET" action="{{ route('inventory') }}" class="mb-3">
                    <div class="row g-2 align-items-center">

                        <div class="col-auto">
                            <select name="product" class="form-select">
                                <option value="">Todos los productos</option>

                                @foreach ($products as $product)

                                    <option value="{{ $product->id }}"
                                        {{ request('product') == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }}
                                    </option>

                                @endforeach
                                
                            </select>
                        </div>

                        <div class="col-auto">
                            <select name="sale" class="form-select">
                                <option value="">Todas las ventas</option>

                                @foreach ($sales as $sale)

                                    <option value="{{ $sale->id }}"
                                        {{ request('sale') == $sale->id ? 'selected' : '' }}>
                                        {{ $sale->sale_number }}
                                    </option>

                                @endforeach

                            </select>
                        </div>

                        <div class="col-auto">
                            <select name="return" class="form-select">
                                <option value="">Todas las devoluciones</option>

                                @foreach ($returns as $return)

                                    <option value="{{ $return->id }}"
                                        {{ request('sale') == $return->id ? 'selected' : '' }}>
                                        {{ $return->return_number }}
                                    </option>

                                @endforeach

                            </select>
                        </div>

                        <div class="col-auto">
                            <select name="type" class="form-select">
                                <option value="">Todos los tipos</option>
                                <option value="entrada" {{ request('type') == 'entrada' ? 'selected' : '' }}>
                                    Entrada
                                </option>
                                <option value="salida" {{ request('type') == 'salida' ? 'selected' : '' }}>
                                    Salida
                                </option>
                            </select>
                        </div>

                        <div class="col-auto">
                            <select name="reason" class="form-select">
                                <option value="">Todos los motivos</option>
                                <option value="registro inicial"
                                    {{ request('reason') == 'registro inicial' ? 'selected' : '' }}>
                                    Registro inicial
                                </option>
                                <option value="Ajuste" {{ request('reason') == 'Ajuste' ? 'selected' : '' }}>
                                    Ajuste
                                </option>
                                <option value="Vendido" {{ request('reason') == 'Vendido' ? 'selected' : '' }}>
                                    Vendido
                                </option>
                                <option value="Devolucion" {{ request('reason') == 'Devolucion' ? 'selected' : '' }}>
                                    Devolución
                                </option>
                            </select>
                        </div>

                        <!-- Nuevo filtro de Año -->
                        <div class="col-auto">
                            <select name="year" class="form-select">
                                <option value="">Todos los años</option>
                                @foreach ($years as $year)
                                    <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Nuevo filtro de Mes -->
                        <div class="col-auto">
                            <select name="month" class="form-select">
                                <option value="">Todos los meses</option>
                                @foreach ($months as $monthNum => $monthName)
                                    <option value="{{ $monthNum }}"
                                        {{ request('month') == $monthNum ? 'selected' : '' }}>
                                        {{ $monthName }}
                                    </option>
                                @endforeach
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
                        <h3 class="mb-0">Movimientos del inventario</h3>
                        <div>

                            <!-- Información de filtros activos -->

                            @if (request()->hasAny(['product', 'sale', 'type', 'reason', 'year', 'month']))
                                <small class="text-muted">
                                    <i class="fas fa-filter me-1"></i>

                                    Filtros activos:

                                    @if (request('year'))
                                        Año {{ request('year') }}
                                    @endif

                                    @if (request('month'))
                                        - {{ $months[request('month')] ?? 'Mes' }}
                                    @endif

                                </small>
                            @endif
                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="categoryTable">
                            <thead>
                                <tr>
                                    <th>Fecha y hora</th>
                                    <th>Producto</th>
                                    <th>Motivo</th>
                                    <th>Tipo</th>
                                    <th>Stock anterior</th>
                                    <th>Ajuste</th>
                                    <th>Stock final</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($movements as $movement)
                                    <tr style="font-size: 15px">
                                        <td>{{ $movement->movement_date->format('d/m/Y H:i') }}</td>
                                        <td>{{ $movement->product->name }}</td>

                                        @switch($movement->reason)
                                            @case('Vendido')
                                                <td>{{ $movement->reason }} : <a
                                                        href="{{ route('sale', ['sale' => $movement->sale_id]) }}"class="link">{{ $movement->sale->sale_number }}</a>
                                                </td>
                                            @break

                                            @case('Devolucion')
                                                <td>{{ $movement->reason }} : <a
                                                        href="{{ route('return.info', ['return' => $movement->return_id]) }}"class="link">{{ $movement->return->return_number }}</a>
                                                </td>
                                            @break

                                            @default
                                                <td>{{ $movement->reason }}</td>
                                        @endswitch



                                        <x-status>{{ $movement->type }}</x-status>
                                        <td>{{ $movement->stock_before }}</td>
                                        <td>{{ $movement->quantity }}</td>
                                        <td>{{ $movement->stock_after }}</td>
                                    </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted fst-italic">
                                                <i class="fas fa-info-circle me-2"></i> No hay movimientos de inventario
                                                registrados aún.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            {{ $movements->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @section('script')
            @vite('resources/js/modules/inventory/inventory.js')
        @endsection

    @endsection
