<!-- Topbar -->
<div id="topbar">
    <div class="d-flex align-items-center">
        <div class="sidebar-toggle me-2">
            <i class="fas fa-bars"></i>
        </div>

        @if ($_SERVER['REQUEST_URI'] != '/dashboard' && !str_contains($_SERVER['REQUEST_URI'], '/collaborator/services/'))

            <div class="button-group">
                <button onclick="history.back()" class="update-btn">
                    <i class="fas fa-chevron-left"></i> Volver
                </button>
            </div>
        
        @endif

    </div>

    <div class="topbar-right">
        <div class="user-info">

            <div class="i-container">
                <i id="icon-user" class="fas fa-user icon-user"></i>
            </div>

            <div class="user-name">
                <h6 class="mb-0"> {{ $session->name }} </h6>
                <small class="text-muted"> {{ $session->role }} </small>
            </div>

            <div class="user-dropdown">
                <div class="user-dropdown-header">
                    <div class="i-container">
                        <i id="icon-user" class="fas fa-user icon-user"></i>
                    </div>
                    <h6 class="mb-0"> {{ $session->name }} </h6>
                    <small class="text-muted"> {{ $session->email }} </small>
                </div>
                <div class="user-dropdown-body">
                    <a href="{{ route('profile') }}" class="dropdown-item">
                        <i class="fas fa-user"></i> Mi Perfil
                    </a>
                    <div class="dropdown-divider"></div>

                    <form action="{{ route('logout') }}" method="POST" id="logout-form">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
