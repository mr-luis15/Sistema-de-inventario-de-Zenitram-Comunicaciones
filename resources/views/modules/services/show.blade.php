@extends('layouts.main')

@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection

@section('title', 'Servicio')

@section('content')

@include('layouts.menu')

@include('layouts.topbar')

<div id="main-content">
    <div class="page-title">
        <h1>Servicio</h1>
        <p>Aquí puedes visualizar y manejar toda la información de tu servicio asignado</p>
    </div>
    <div class="row">
        <div class="col-lg-12">

            <div class="button-group-panel">

                @php
                    $user = Auth::user();
                @endphp

                @if($user->role === 'Administrador')

                    <a href="{{ route('services') }}" class="update-btn">Ver servicios</a>

                @elseif($user->role === 'Colaborador')

                    <a href="{{ route('my.assigned.services', ['collaborator' => $user->id]) }}" class="update-btn">Ver servicios</a>

                @endif

            </div>

            <!-- Información del Servicio -->
            @if(isset($service))
                <div class="service-detail-card" style="margin-top: 10px">
                    <div class="service-header">
                        <div class="service-id">Servicio: #{{ $service->id }}</div>
                        <div id="service-status" class="status-badge-invoice status-{{ $service->status }}">{{ $service->status }}</div>
                    </div>

                    <div class="service-body">
                        <!-- Información del Cliente -->
                        <div class="info-section">
                            <div class="info-title">
                                Información del Cliente
                            </div>
                            <div class="info-content">
                                <div class="info-item">
                                    <span class="info-label">Nombre:</span>
                                    <span class="info-value">{{ $service->client->name ?? 'No asignado' }}</span>
                                </div>
                                @if($service->client && $service->client->email)
                                <div class="info-item">
                                    <span class="info-label">Correo:</span>
                                    <span class="info-value">{{ $service->client->email }}</span>
                                </div>
                                @endif
                                @if($service->client && $service->client->phone)
                                <div class="info-item">
                                    <span class="info-label">Teléfono:</span>
                                    <span class="info-value">{{ $service->client->prefix . ' ' . $service->client->phone }}</span>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Información del Servicio -->
                        <div class="info-section">
                            <div class="info-title">
                                Detalles del Servicio
                            </div>
                            <div class="info-content">
                                @if($service->address)
                                <div class="info-item">
                                    <span class="info-label">Dirección:</span>
                                    <span class="info-value">{{ $service->address }}</span>
                                </div>
                                @endif

                                @if($service->scheduled_at)
                                <div class="info-item">
                                    <span class="info-label">Fecha del servico:</span>
                                    <span class="info-value">{{ $service->scheduled_at->format('d / m / Y') }}</span>
                                </div>
                                @endif

                                    @if($service->scheduled_at)
                                        <div class="info-item">
                                            <span class="info-label">Hora del servico:</span>
                                            <span class="info-value">{{ $service->scheduled_at->format('H:i') }}</span>
                                        </div>
                                    @endif

                            </div>
                        </div>

                        <!-- Observaciones del cliente -->
                        @if($service->client_observations)

                        <div class="info-section observations-section">
                            <div class="info-title">
                                Observaciones del cliente
                            </div>
                            <div class="observations-box">
                                <p class="observations-text">{{ $service->client_observations }}</p>
                            </div>
                        </div>

                        @endif




                        <!-- Observaciones del colaborador -->
                        @if($service->collaborator_observations)

                            <div class="info-section observations-section">
                                <div class="info-title">
                                    Observaciones del colaborador
                                </div>
                                <div class="observations-box">
                                    <p class="observations-text">{{ $service->collaborator_observations }}</p>
                                </div>
                            </div>

                        @endif

                        @if($service->status === 'pendiente' || $service->status === 'reprogramado')

                            <!-- Botones de Acción -->

                            <div class="action-section">
                                @if($service->status !== 'completed' && $service->status !== 'cancelled')
                                <div class="action-buttons">
                                    <button class="btn-action btn-complete" id="complete-service-button" data-id="{{ $service->id }}">
                                        <i class="fas fa-check-circle"></i>
                                        Marcar como Completado
                                    </button>

                                    <button class="btn-action btn-reschedule" id="reprogram-service-button" data-id="{{ $service->id }}">
                                        <i class="fas fa-calendar-alt"></i>
                                        Reprogramar Fecha
                                    </button>


                                    @if($user->role === 'Administrador')

                                        <button class="update-btn-danger" id="cancel-service-button" data-id="{{ $service->id }}">
                                            <i class="fas fa-calendar-alt"></i>
                                            Cancelar servicio
                                        </button>

                                    @endif

                                </div>
                                @else
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i>
                                    Este servicio ya ha sido {{ $service->status === 'completado' ? 'completado' : 'cancelado' }}.
                                </div>
                                @endif
                            </div>

                        @endif
                    </div>
                </div>


                <!-- Modal para reprogramar o completar -->

                <div id="reprogram-service-modal" class="modal-create">
                    <div class="modal-content-create">
                        <div class="modal-header-create">
                            <h3>Reprogramar pedido</h3>
                        </div>

                        <hr>

                        <form>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="quantity-product">Nueva fecha:</label>
                                    <input type="date" id="scheduled-date-input" name="scheduled_date" placeholder="Nueva fecha del servicio">
                                </div>

                                <div class="form-group">
                                    <label for="price-product">Nueva hora:</label>
                                    <input type="time" id="scheduled-time-input" name="scheduled_time" placeholder="Nueva hora del servicio">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="quantity-product">Observaciones del colaborador:</label>
                                    <textarea name="collaborator_observations" id="collaborator-observations-reprogram" placeholder="Aqui van las observaciones del colaborador sobre el servicio"></textarea>
                                </div>
                            </div>

                            <input type="hidden" value="reprogramado" name="status">

                            <div class="form-row">
                                <button type="button" id="btn-close-modal-reprogram" class="update-btn-danger btn-modal-product">
                                    Cancelar
                                </button>

                                <button type="button" id="reprogram-button" data-id="{{ $service->id }}" class="update-btn btn-modal-product">
                                    Reprogramar servicio
                                </button>
                            </div>
                        </form>


                    </div>
                </div>

                <!-- Modal para completar servicio -->

                <div id="complete-service-modal" class="modal-create">
                    <div class="modal-content-create">
                        <div class="modal-header-create">
                            <h3>Marcar servicio como completado</h3>
                        </div>

                        <hr>

                        <form>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="quantity-product">Observaciones del colaborador:</label>
                                    <textarea id="collaborator-observations-complete" name="collaborator_observations" placeholder="Aqui van las observaciones del colaborador sobre el servicio" required></textarea>
                                </div>
                            </div>

                            <input type="hidden" name="status" value="completado">

                            <div class="form-row">
                                <button type="button" id="btn-close-modal-complete" class="update-btn-danger btn-modal-product">
                                    Cancelar
                                </button>

                                <button type="button" id="complete-button" data-id="{{ $service->id }}" class="update-btn btn-modal-product">
                                    Completar servicio
                                </button>
                            </div>

                        </form>


                    </div>
                </div>



            @else
                <div class="service-detail-card">
                    <div class="service-body">
                        <div class="empty-state">
                            <i class="fas fa-exclamation-triangle"></i>
                            <h4>Servicio no encontrado</h4>
                            <p>No se pudo cargar la información del servicio solicitado.</p>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>


@section('script')
    @vite('resources/js/modules/services/show-service.js')
@endsection

@endsection
