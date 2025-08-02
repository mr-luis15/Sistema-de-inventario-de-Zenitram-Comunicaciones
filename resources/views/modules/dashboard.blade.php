@extends('layouts.main')

@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection

@section('title', 'Dashboard | Panel principal')

@section('content')

@include('layouts.menu')

@include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Panel de Administración</h1>
            <p>Resumen de estadísticas y actividad reciente</p>
        </div>

        <div class="row" id="modules-group">
            <div class="col-md-6 col-lg-3 module" data-module = "users">
                <div class="stats-card">
                    <div class="stats-icon bg-primary-light">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stats-info">

                        <h2>{{ $usersCount }}</h2>

                        <p>Número de usuarios</p>

                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 module" data-module = "products">
                <div class="stats-card">
                    <div class="stats-icon bg-success-light">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stats-info">

                        <h2> {{ $products }} </h2>

                        <p>Número de productos</p>

                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 module" data-module = "suppliers">
                <div class="stats-card">
                    <div class="stats-icon bg-warning-light">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stats-info">

                        <h2> {{ $suppliers }} </h2>

                        <p>Número de proveedores</p>

                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 module" data-module = "suscriptions">
                <div class="stats-card">
                    <div class="stats-icon bg-danger-light">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="stats-info">

                        <h2>{{ $suscriptions  }}</h2>

                        <p>Número de suscripciones</p>

                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="data-table">
                    <div class="data-table-header">
                        <h3>Usuarios registrados</h3>
                        <button onclick="window.location.href='{{ route('users') }}'" class="btn btn-sm btn-primary">Ver Todos</button>
                    </div>

                    <div class="table-responsive">
                        <table id="usersTable" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Correo</th>
                                    <th>Telefono</th>
                                    <th>Estatus</th>
                                    <th>Rol</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($users as $user)

                                    <tr>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <x-phone>{{ $user->phone }}</x-phone>
                                        <x-status>{{ $user->status  }}</x-status>
                                        <td>{{ $user->role }}</td>
                                    </tr>

                                @endforeach

                            </tbody>
                        </table>

                        {{ $users->links() }}

                    </div>
                </div>
            </div>

            <!-- Recent Activity -->

            {{-- <div class="col-lg-4">
                <div class="activity-container">
                    <div class="activity-header">
                        <h3>Actividad Reciente</h3>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon bg-primary-light text-primary">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="activity-content">
                            <h5>Nuevo usuario registrado</h5>
                            <p>Carlos Martínez se ha registrado en la plataforma</p>
                        </div>
                        <div class="activity-time">Hace 10 min</div>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon bg-success-light text-success">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="activity-content">
                            <h5>Nuevo pedido recibido</h5>
                            <p>Pedido #ORD-006 por $420.00</p>
                        </div>
                        <div class="activity-time">Hace 45 min</div>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon bg-warning-light text-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="activity-content">
                            <h5>Problema de pago</h5>
                            <p>El pedido #ORD-002 tiene un problema de pago</p>
                        </div>
                        <div class="activity-time">Hace 2 horas</div>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon bg-danger-light text-danger">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="activity-content">
                            <h5>Pedido cancelado</h5>
                            <p>Pedido #ORD-004 cancelado por el cliente</p>
                        </div>
                        <div class="activity-time">Hace 5 horas</div>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon bg-primary-light text-primary">
                            <i class="fas fa-comment"></i>
                        </div>
                        <div class="activity-content">
                            <h5>Nuevo mensaje</h5>
                            <p>Tienes un nuevo mensaje de María López</p>
                        </div>
                        <div class="activity-time">Hace 1 día</div>
                    </div>
                </div>
            </div> --}}
        </div>
    </div>

@section('script')
    @vite('resources/js/modules/dashboard.js');
@endsection

@endsection
