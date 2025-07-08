<div id="sidebar">
    <div class="sidebar-header">
        <a href=" {{ route('dashboard') }} ">
            <h3><i class="fas fa-user"></i> {{ $session->name }}</h3>
        </a>
    </div>

    <ul class="nav flex-column sidebar-menu">
        <li class="nav-item">
            <a class="nav-link" href=" {{ route('dashboard') }} ">
                <i class="fas fa-home"></i> <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href=" {{ route('users') }} ">
                <i class="fas fa-users"></i> <span>Usuarios</span>
                <!--<span class="badge bg-danger">12</span>-->
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href=" {{ route('email') }} ">
                <i class="fas fa-envelope"></i> <span>Enviar mensaje</span>
                <!--<span class="badge bg-danger">12</span>-->
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-shopping-cart"></i> <span>Pedidos</span>
                <!--<span class="badge bg-success">24</span>-->
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-box"></i> <span>Productos</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-chart-pie"></i> <span>Análisis</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-cog"></i> <span>Configuración</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-calendar-alt"></i> <span>Calendario</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-comments"></i> <span>Mensajes</span>
                <!--<span class="badge bg-primary">5</span>-->
            </a>
        </li>
        <li class="nav-item mt-auto">
            <a class="nav-link" href="#">
                <i class="fas fa-question-circle"></i> <span>Ayuda</span>
            </a>
        </li>
        <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="nav-link" type="submit">
                    <i class="fas fa-sign-out-alt"></i> <span>Cerrar sesion</span>
                </button>
            </form>
        </li>
    </ul>
</div>
