@extends('layouts.main')

@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection

@section('title', 'Información del Cliente')

@section('content')

    @include('layouts.menu')
    @include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Cliente</h1>
            <p>Aquí puedes visualizar toda la información detallada del cliente</p>
        </div>

        <div class="row">
            <div class="col-lg-12">

                <div class="button-group-panel">
                    <a href="/clients" class="btn btn-sm btn-primary">Ver todos los clientes</a>
                    <a href="/clients/{{ $client->id }}/edit" class="btn btn-sm btn-warning">Editar cliente</a>
                </div>

                <style>
                    .container-client {
                        max-width: 100%;
                        margin: 0 auto;
                    }

                    .client-card {
                        background: white;
                        border-radius: 16px;
                        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
                        overflow: hidden;
                        border: 1px solid #e2e8f0;
                    }

                    /* Header del cliente */
                    .client-header {
                        background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%);
                        padding: 2rem 2.5rem;
                        color: white;
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                    }

                    .client-info {
                        display: flex;
                        flex-direction: column;
                        gap: 0.25rem;
                    }

                    .client-name {
                        font-size: 2rem;
                        font-weight: 700;
                        margin: 0;
                        letter-spacing: -0.025em;
                    }

                    .client-subtitle {
                        font-size: 0.95rem;
                        opacity: 0.8;
                        font-weight: 400;
                    }

                    .client-status {
                        display: flex;
                        align-items: center;
                        gap: 1rem;
                    }

                    .status-badge {
                        display: inline-flex;
                        align-items: center;
                        gap: 0.5rem;
                        padding: 0.625rem 1.25rem;
                        border-radius: 25px;
                        font-size: 0.8rem;
                        font-weight: 600;
                        text-transform: uppercase;
                        letter-spacing: 0.05em;
                        white-space: nowrap;
                    }

                    .status-activo {
                        background: #dcfce7;
                        color: #166534;
                        border: 1px solid #bbf7d0;
                    }

                    .status-inactivo {
                        background: #fef2f2;
                        color: #991b1b;
                        border: 1px solid #fecaca;
                    }

                    .status-dot {
                        width: 8px;
                        height: 8px;
                        border-radius: 50%;
                    }

                    .status-activo .status-dot {
                        background: #22c55e;
                    }

                    .status-inactivo .status-dot {
                        background: #ef4444;
                    }

                    /* Contenido principal */
                    .client-content {
                        padding: 2rem;
                    }

                    /* Stats cards superiores */
                    .stats-grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                        gap: 1.5rem;
                        margin-bottom: 2.5rem;
                    }

                    .stat-card {
                        background: #f8fafc;
                        padding: 1.5rem;
                        border-radius: 12px;
                        border: 1px solid #e2e8f0;
                        text-align: center;
                        transition: transform 0.2s ease;
                    }

                    .stat-card:hover {
                        transform: translateY(-2px);
                        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                    }

                    .stat-number {
                        font-size: 2rem;
                        font-weight: 700;
                        color: #0f766e;
                        margin-bottom: 0.5rem;
                    }

                    .stat-label {
                        font-size: 0.875rem;
                        color: #64748b;
                        font-weight: 500;
                        text-transform: uppercase;
                        letter-spacing: 0.05em;
                    }

                    /* Grid principal */
                    .content-grid {
                        display: grid;
                        grid-template-columns: 380px 1fr;
                        gap: 2.5rem;
                    }

                    /* Panel de información personal */
                    .info-panel {
                        background: #f8fafc;
                        padding: 2rem;
                        border-radius: 12px;
                        border: 1px solid #e2e8f0;
                        height: fit-content;
                    }

                    .panel-title {
                        font-size: 1.125rem;
                        font-weight: 600;
                        color: #1e293b;
                        margin-bottom: 1.25rem;
                        padding-bottom: 0.75rem;
                        border-bottom: 1px solid #e2e8f0;
                        display: flex;
                        align-items: center;
                        gap: 0.5rem;
                    }

                    .info-grid {
                        display: grid;
                        gap: 1rem;
                    }

                    .info-row {
                        display: flex;
                        flex-direction: column;
                        gap: 0.25rem;
                        padding: 0.75rem 0;
                        border-bottom: 1px solid #e2e8f0;
                    }

                    .info-row:last-child {
                        border-bottom: none;
                    }

                    .info-label {
                        font-size: 0.75rem;
                        color: #64748b;
                        font-weight: 500;
                        text-transform: uppercase;
                        letter-spacing: 0.05em;
                    }

                    .info-value {
                        font-size: 0.875rem;
                        color: #1e293b;
                        font-weight: 600;
                    }

                    /* Sección de pedidos y servicios */
                    .details-section {
                        display: grid;
                        gap: 2rem;
                    }

                    .section-card {
                        background: white;
                        border: 1px solid #e2e8f0;
                        border-radius: 12px;
                        overflow: hidden;
                    }

                    .section-header {
                        background: #f8fafc;
                        padding: 1.5rem 2rem;
                        border-bottom: 1px solid #e2e8f0;
                        display: flex;
                        justify-content: between;
                        align-items: center;
                    }

                    .section-title {
                        font-size: 1.125rem;
                        font-weight: 600;
                        color: #1e293b;
                        display: flex;
                        align-items: center;
                        gap: 0.5rem;
                    }

                    .section-count {
                        background: #0f766e;
                        color: white;
                        padding: 0.25rem 0.75rem;
                        border-radius: 50px;
                        font-size: 0.75rem;
                        font-weight: 600;
                        margin-left: auto;
                    }

                    /* Lista de items */
                    .items-list {
                        max-height: 300px;
                        overflow-y: auto;
                    }

                    .item-row {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        padding: 1rem 2rem;
                        border-bottom: 1px solid #f1f5f9;
                        transition: background-color 0.2s ease;
                    }

                    .item-row:hover {
                        background: #f8fafc;
                    }

                    .item-row:last-child {
                        border-bottom: none;
                    }

                    .item-main {
                        display: flex;
                        flex-direction: column;
                        gap: 0.25rem;
                    }

                    .item-title {
                        font-size: 0.875rem;
                        font-weight: 600;
                        color: #1e293b;
                    }

                    .item-subtitle {
                        font-size: 0.75rem;
                        color: #64748b;
                    }

                    .item-meta {
                        display: flex;
                        flex-direction: column;
                        align-items: flex-end;
                        gap: 0.25rem;
                    }

                    .item-value {
                        font-size: 0.875rem;
                        font-weight: 600;
                        color: #059669;
                    }

                    .item-date {
                        font-size: 0.75rem;
                        color: #64748b;
                    }

                    .item-status {
                        font-size: 0.7rem;
                        padding: 0.25rem 0.5rem;
                        border-radius: 12px;
                        font-weight: 500;
                        text-transform: uppercase;
                        letter-spacing: 0.05em;
                    }

                    .status-pendiente {
                        background: #f1f5f9;
                        color: #475569;
                    }

                    .status-aprobado {
                        background: #dcfce7;
                        color: #166534;
                    }

                    .status-rechazado {
                        background: #fef2f2;
                        color: #991b1b;
                    }

                    .empty-state {
                        text-align: center;
                        padding: 3rem 2rem;
                        color: #64748b;
                    }

                    .empty-icon {
                        font-size: 3rem;
                        margin-bottom: 1rem;
                        opacity: 0.5;
                    }

                    /* Responsive Design */
                    @media (max-width: 768px) {
                        .client-header {
                            padding: 1.5rem 1rem;
                            flex-direction: column;
                            gap: 1rem;
                            text-align: center;
                        }

                        .client-name {
                            font-size: 1.5rem;
                        }

                        .content-grid {
                            grid-template-columns: 1fr;
                            gap: 1.5rem;
                        }

                        .client-content {
                            padding: 1.5rem;
                        }

                        .info-panel {
                            padding: 1.5rem;
                        }

                        .section-header {
                            padding: 1rem 1.5rem;
                        }

                        .item-row {
                            padding: 0.75rem 1.5rem;
                            flex-direction: column;
                            align-items: flex-start;
                            gap: 0.5rem;
                        }

                        .item-meta {
                            align-items: flex-start;
                            width: 100%;
                        }

                        .stats-grid {
                            grid-template-columns: repeat(2, 1fr);
                        }
                    }

                    @media (max-width: 480px) {
                        .stats-grid {
                            grid-template-columns: 1fr;
                        }

                        .client-name {
                            font-size: 1.25rem;
                        }

                        .stat-number {
                            font-size: 1.5rem;
                        }
                    }
                </style>

                <div class="container-client">
                    <div class="client-card">
                        <!-- Header del Cliente -->
                        <div class="client-header">
                            <div class="client-info">
                                <h1 class="client-name">{{ $client->name }}</h1>
                                <p class="client-subtitle">Cliente desde {{ $client->created_at->format('F Y') }}</p>
                            </div>

                            <div class="client-status">
                                @if($client->status === 'activo')
                                    <div class="status-badge status-activo">
                                        <div class="status-dot"></div>
                                        <span>Activo</span>
                                    </div>
                                @else
                                    <div class="status-badge status-inactivo">
                                        <div class="status-dot"></div>
                                        <span>Inactivo</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Contenido Principal -->
                        <div class="client-content">
                            <!-- Stats Cards -->
                            <div class="stats-grid">
                                <div class="stat-card">
                                    <div class="stat-number">{{ $client->orders->count() }}</div>
                                    <div class="stat-label">Pedidos Totales</div>
                                </div>
                                <div class="stat-card">
                                    <div class="stat-number">{{ $client->services->count() ?? 0 }}</div>
                                    <div class="stat-label">Servicios</div>
                                </div>
                                <div class="stat-card">
                                    <div class="stat-number">${{ number_format($client->orders->sum('total'), 2) }}</div>
                                    <div class="stat-label">Total Facturado</div>
                                </div>
                                <div class="stat-card">
                                    <div class="stat-number">{{ $client->orders->where('status', 'aprobado')->count() }}</div>
                                    <div class="stat-label">Pedidos Aprobados</div>
                                </div>
                            </div>

                            <!-- Grid Principal -->
                            <div class="content-grid">
                                <!-- Panel de Información Personal -->
                                <div class="info-panel">
                                    <h2 class="panel-title">
                                        <span>👤</span>
                                        Información Personal
                                    </h2>
                                    <div class="info-grid">
                                        <div class="info-row">
                                            <span class="info-label">Nombre Completo</span>
                                            <span class="info-value">{{ $client->name }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label">Email</span>
                                            <span class="info-value">{{ $client->email ?? 'No especificado' }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label">Teléfono</span>
                                            <span class="info-value">{{ $client->phone ?? 'No especificado' }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label">Dirección</span>
                                            <span class="info-value">{{ $client->address ?? 'No especificada' }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label">Fecha de Registro</span>
                                            <span class="info-value">{{ $client->created_at->format('d/m/Y') }}</span>
                                        </div>
                                        <div class="info-row">
                                            <span class="info-label">Última Actualización</span>
                                            <span class="info-value">{{ $client->updated_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sección de Detalles -->
                                <div class="details-section">
                                    <!-- Pedidos -->
                                    <div class="section-card">
                                        <div class="section-header">
                                            <h3 class="section-title">
                                                <span>📦</span>
                                                Pedidos Recientes
                                            </h3>
                                            <div class="section-count">{{ $client->orders->count() }}</div>
                                        </div>
                                        <div class="items-list">
                                            @forelse($client->orders->sortByDesc('created_at')->take(5) as $order)
                                                <div class="item-row">
                                                    <div class="item-main">
                                                        <div class="item-title">Pedido #{{ $order->order_number }}</div>
                                                        <div class="item-subtitle">{{ $order->details->count() }} productos</div>
                                                    </div>
                                                    <div class="item-meta">
                                                        <div class="item-value">${{ number_format($order->total, 2) }}</div>
                                                        <div class="item-date">{{ $order->created_at->format('d/m/Y') }}</div>
                                                        <div class="item-status status-{{ $order->status }}">{{ $order->status }}</div>
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="empty-state">
                                                    <div class="empty-icon">📦</div>
                                                    <p>No hay pedidos registrados</p>
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>

                                    <!-- Servicios -->
                                    <div class="section-card">
                                        <div class="section-header">
                                            <h3 class="section-title">
                                                <span>🔧</span>
                                                Servicios Asignados
                                            </h3>
                                            <div class="section-count">{{ $client->services->count() ?? 0 }}</div>
                                        </div>
                                        <div class="items-list">
                                            @forelse($client->services ?? [] as $service)
                                                <div class="item-row">
                                                    <div class="item-main">
                                                        <div class="item-title">{{ $service->name ?? $service->title }}</div>
                                                        <div class="item-subtitle">{{ $service->observations ?? 'Sin descripción' }}</div>
                                                    </div>
                                                    <div class="item-meta">
                                                        <div class="item-value">${{ number_format($service->price ?? 0, 2) }}</div>
                                                        <div class="item-date">{{ $service->created_at->format('d/m/Y') }}</div>
                                                        <div class="item-status status-{{ $service->status ?? 'activo' }}">{{ $service->status ?? 'activo' }}</div>
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="empty-state">
                                                    <div class="empty-icon">🔧</div>
                                                    <p>No hay servicios asignados</p>
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @include('layouts._partials.error-div')

    @section('script')
        @vite('resources/js/modules/client-detail.js')
    @endsection

@endsection
