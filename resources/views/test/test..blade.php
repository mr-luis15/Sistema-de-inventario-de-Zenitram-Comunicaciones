@extends('layouts.main')

@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
    <style>
        .service-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border-left: 4px solid #3b82f6;
            overflow: hidden;
        }
        
        .service-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-pending {
            background-color: #fef3c7;
            color: #d97706;
        }
        
        .status-in-progress {
            background-color: #dbeafe;
            color: #2563eb;
        }
        
        .status-completed {
            background-color: #d1fae5;
            color: #059669;
        }
        
        .status-cancelled {
            background-color: #fecaca;
            color: #dc2626;
        }
        
        .service-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
        }
        
        .service-body {
            padding: 1.5rem;
        }
        
        .service-meta {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #6b7280;
            font-size: 0.9rem;
            margin-bottom: 0.75rem;
        }
        
        .service-meta i {
            width: 16px;
            color: #9ca3af;
        }
        
        .btn-action {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .btn-primary {
            background-color: #3b82f6;
            color: white;
            border: none;
        }
        
        .btn-primary:hover {
            background-color: #2563eb;
            color: white;
        }
        
        .btn-success {
            background-color: #10b981;
            color: white;
            border: none;
        }
        
        .btn-success:hover {
            background-color: #059669;
            color: white;
        }
        
        .btn-secondary {
            background-color: #6b7280;
            color: white;
            border: none;
        }
        
        .btn-secondary:hover {
            background-color: #4b5563;
            color: white;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6b7280;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #d1d5db;
        }
        
        .search-filter-bar {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }
        
        .filter-group {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .form-control {
            border-radius: 8px;
            border: 1px solid #d1d5db;
            padding: 0.5rem 0.75rem;
        }
        
        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
    </style>
@endsection

@section('title', 'Servicio')

@section('content')

@include('layouts.menu')

@include('layouts.topbar')

<div id="main-content">
    <div class="page-title">
        <h1>Servicio</h1>
        <p>Aquí puedes visualizar y manejar toda la información de tus servicios</p>
    </div>
    <div class="row">
        <div class="col-lg-12">

            <!-- Barra de búsqueda y filtros -->
            <div class="search-filter-bar">
                <div class="filter-group">
                    <div class="flex-grow-1">
                        <input type="text" class="form-control" placeholder="Buscar servicios..." id="searchServices">
                    </div>
                    <select class="form-control" id="filterStatus" style="width: 200px;">
                        <option value="">Todos los estados</option>
                        <option value="pending">Pendiente</option>
                        <option value="in-progress">En Progreso</option>
                        <option value="completed">Completado</option>
                        <option value="cancelled">Cancelado</option>
                    </select>
                    <button class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nuevo Servicio
                    </button>
                </div>
            </div>

            <!-- Lista de Servicios -->
            @if(isset($services) && $services->count() > 0)
                <div class="row" id="servicesContainer">
                    @foreach($services as $service)
                        <div class="col-lg-6 col-xl-4 mb-4 service-item" 
                             data-status="{{ $service->status }}" 
                             data-search="{{ strtolower($service->client->name ?? '') }} {{ strtolower($service->address ?? '') }}">
                            <div class="service-card">
                                <div class="service-header">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h5 class="mb-1">Servicio #{{ $service->id }}</h5>
                                            <p class="mb-0 opacity-75">
                                                <i class="fas fa-user"></i> 
                                                {{ $service->client->name ?? 'Cliente no asignado' }}
                                            </p>
                                        </div>
                                        <span class="status-badge status-{{ $service->status }}">
                                            {{ ucfirst($service->status) }}
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="service-body">
                                    @if($service->address)
                                        <div class="service-meta">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <span>{{ $service->address }}</span>
                                        </div>
                                    @endif
                                    
                                    @if($service->collaborator)
                                        <div class="service-meta">
                                            <i class="fas fa-user-tie"></i>
                                            <span>{{ $service->collaborator->name }}</span>
                                        </div>
                                    @endif
                                    
                                    @if($service->scheduled_at)
                                        <div class="service-meta">
                                            <i class="fas fa-calendar"></i>
                                            <span>{{ $service->scheduled_at->format('d/m/Y') }}</span>
                                        </div>
                                    @endif
                                    
                                    @if($service->completed_at)
                                        <div class="service-meta">
                                            <i class="fas fa-check-circle"></i>
                                            <span>Completado: {{ $service->completed_at->format('d/m/Y') }}</span>
                                        </div>
                                    @endif
                                    
                                    @if($service->observations)
                                        <div class="service-meta">
                                            <i class="fas fa-sticky-note"></i>
                                            <span>{{ Str::limit($service->observations, 50) }}</span>
                                        </div>
                                    @endif
                                    
                                    <div class="mt-3 d-flex gap-2 flex-wrap">
                                        <a href="{{ route('services.show', $service->id) }}" class="btn-action btn-primary">
                                            <i class="fas fa-eye"></i> Ver
                                        </a>
                                        
                                        @if($service->status !== 'completed')
                                            <a href="{{ route('services.edit', $service->id) }}" class="btn-action btn-secondary">
                                                <i class="fas fa-edit"></i> Editar
                                            </a>
                                            
                                            @if($service->status !== 'in-progress')
                                                <button class="btn-action btn-success" onclick="markAsInProgress({{ $service->id }})">
                                                    <i class="fas fa-play"></i> Iniciar
                                                </button>
                                            @else
                                                <button class="btn-action btn-success" onclick="markAsCompleted({{ $service->id }})">
                                                    <i class="fas fa-check"></i> Completar
                                                </button>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Paginación si está disponible -->
                @if(method_exists($services, 'links'))
                    <div class="d-flex justify-content-center mt-4">
                        {{ $services->links() }}
                    </div>
                @endif
                
            @else
                <!-- Estado vacío -->
                <div class="service-card">
                    <div class="empty-state">
                        <i class="fas fa-clipboard-list"></i>
                        <h4>No hay servicios registrados</h4>
                        <p class="mb-3">Comienza creando tu primer servicio para ver la información aquí.</p>
                        
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>

@section('script')
    @vite('resources/js/modules/services.js')
    <script>
        // Funcionalidad de búsqueda y filtrado
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchServices');
            const statusFilter = document.getElementById('filterStatus');
            const serviceItems = document.querySelectorAll('.service-item');
            
            function filterServices() {
                const searchTerm = searchInput.value.toLowerCase();
                const statusValue = statusFilter.value;
                
                serviceItems.forEach(item => {
                    const searchData = item.dataset.search;
                    const statusData = item.dataset.status;
                    
                    const matchesSearch = searchData.includes(searchTerm);
                    const matchesStatus = !statusValue || statusData === statusValue;
                    
                    if (matchesSearch && matchesStatus) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            }
            
            searchInput.addEventListener('input', filterServices);
            statusFilter.addEventListener('change', filterServices);
        });
        
        // Funciones para cambiar el estado de los servicios
        function markAsInProgress(serviceId) {
            if (confirm('¿Está seguro de marcar este servicio como "En Progreso"?')) {
                // Aquí iría la llamada AJAX para actualizar el estado
                fetch(`/services/${serviceId}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ status: 'in-progress' })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        }
        
        function markAsCompleted(serviceId) {
            if (confirm('¿Está seguro de marcar este servicio como "Completado"?')) {
                fetch(`/services/${serviceId}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ 
                        status: 'completed',
                        completed_at: new Date().toISOString().split('T')[0]
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        }
    </script>
@endsection

@endsection