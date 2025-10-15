@switch(Auth::user()->role)
    @case('Administrador')
        <div id="sidebar">
            <div class="sidebar-header">
                <a href=" {{ route('dashboard') }} ">
                    <h3><i class="fas fa-user"></i> {{ $session->name }}</h3>
                </a>
            </div>

            <ul class="nav flex-column sidebar-menu">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard') }}">
                        <i class="fas fa-home"></i> <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('users') }}">
                        <i class="fas fa-users"></i> <span>Usuarios</span>
                        {{-- <span class="badge bg-danger">12</span> --}}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('suppliers') }}">
                        <i class="fas fa-caravan"></i> <span>Proveedores</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('categories') }}">
                        <i class="fas fa-sitemap"></i> <span>Categorías</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('products') }}">
                        <i class="fas fa-boxes"></i> <span>Productos</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('plans') }}">
                        <i class="fas fa-copy"></i> <span>Planes</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('subscriptions') }}">
                        <i class="fas fa-wifi"></i> <span>Suscripciones</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('services') }}">
                        <i class="fas fa-cogs"></i> <span>Servicios</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('orders') }}">
                        <i class="fas fa-calendar"></i> <span>Pedidos</span>
                        {{-- <span class="badge bg-danger">12</span> --}}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('sales') }}">
                        <i class="fas fa-money-check"></i> <span>Ventas</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('returns') }}">
                        <i class="fas fa-backward"></i> <span>Devoluciones</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('inventory') }}">
                        <i class="fas fa-warehouse"></i> <span>Inventario</span>
                    </a>
                </li>


                <li class="nav-item mt-auto">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="nav-link" type="submit">
                            <i class="fas fa-sign-out-alt"></i> <span>Cerrar sesion</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    @break

    @case('Colaborador')
        <div id="sidebar">
            <div class="sidebar-header">
                <a href=" {{ route('dashboard') }} ">
                    <h3><i class="fas fa-user"></i> {{ $session->name }}</h3>
                </a>
            </div>

            <ul class="nav flex-column sidebar-menu">
                <li class="nav-item">
                    <a class="nav-link" href=" {{ route('my.assigned.services', ['collaborator' => Auth::id()]) }} ">
                        <i class="fas fa-cogs"></i> <span>Servicios</span>
                    </a>
                </li>

                <li class="nav-item mt-auto">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="nav-link" type="submit">
                            <i class="fas fa-sign-out-alt"></i> <span>Cerrar sesion</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    @break

    @default
@endswitch
