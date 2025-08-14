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
            <h1>Panel de Ventas</h1>
            <p>Aquí puedes visualizar y manejar toda la información de tus ventas</p>
        </div>
        <div class="row">
            <div class="col-lg-12">

                {{-- Formulario para filtrar datos --}}
                <form method="GET" action="{{ route('sales') }}" class="mb-3" id="filterForm">
                    <div class="row g-2 align-items-center">

                        <div class="col-auto">
                            <input style="width: 300px" type="text" name="search" class="form-control"
                                placeholder="Buscar por número de venta" value="{{ request('search') }}">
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
                                <option value="pagada" {{ request('status') == 'pagada' ? 'selected' : '' }}>
                                    pagada
                                </option>
                            </select>
                        </div>

                        <div class="col-auto">
                            <select name="year" class="form-select">
                                <option value="">Todos los años</option>
                                @foreach ($years as $year)
                                    <option value="{{ $year }}"
                                        {{ request('year') == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-auto">
                            <select name="month" class="form-select">
                                <option value="">Todos los meses</option>
                                @foreach ($months as $monthNumber => $monthName)
                                    <option value="{{ $monthNumber }}"
                                        {{ request('month') == $monthNumber ? 'selected' : '' }}>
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

                {{-- Botones de reportes --}}
                <div class="mb-3">
                    <div class="d-flex gap-2">
                        <button type="button" id="generatePdfReport" class="update-btn-danger">
                            <i class="fas fa-file-pdf"></i> Generar Reporte PDF
                        </button>
                        <button type="button" id="viewPdfReport" class="update-btn-gray">
                            <i class="fas fa-eye"></i> Ver Reporte en Navegador
                        </button>
                    </div>
                </div>

                <div class="data-table">
                    <div class="data-table-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Ventas registradas</h3>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-primary">{{ $sales->total() }} ventas encontradas</span>
                            @if(request()->hasAny(['search', 'client', 'status', 'year', 'month']))
                                <span class="badge bg-info">Filtros aplicados</span>
                            @endif
                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="saleTable">
                            <thead>
                                <tr>
                                    <th>Número de venta</th>
                                    <th>Cliente</th>
                                    <th>Fecha y hora de venta</th>
                                    <th>Método de pago</th>
                                    <th>Total</th>
                                    <th>Estatus</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($sales as $sale)
                                    <tr>
                                        <td>{{ $sale->sale_number }}</td>
                                        <td>{{ $sale->client->name }}</td>
                                        <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                                        <td>{{ $sale->payment_method ?? 'Efectivo' }}</td>
                                        <td>${{ number_format($sale->total, 2) }}</td>
                                        <x-status>{{ $sale->status }}</x-status>
                                        <td>
                                            <div class="button-group">
                                                <a style="width: 100px" class="update-btn"
                                                    href="{{ route('sale', ['sale' => $sale->id]) }}">
                                                    Ver venta
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td id="tag-element-none" class="text-center text-muted fst-italic" colspan="7">
                                            <i class="fas fa-info-circle me-2"></i> No hay ventas registradas aún.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        {{ $sales->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Formulario oculto para generar reportes --}}
    <form id="reportForm" action="{{ route('export-PDF') }}" method="POST" style="display: none;" target="_blank">
        @csrf
        <input type="hidden" name="search" id="report_search">
        <input type="hidden" name="client" id="report_client">
        <input type="hidden" name="status" id="report_status">
        <input type="hidden" name="year" id="report_year">
        <input type="hidden" name="month" id="report_month">
        <input type="hidden" name="format" id="report_format" value="download">
    </form>

    @section('script')
        @vite('resources/js/modules/sales/sales.js')
    @endsection

@endsection