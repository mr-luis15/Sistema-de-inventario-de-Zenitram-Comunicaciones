 <!-- Topbar -->
 <div id="topbar">
     <div class="d-flex align-items-center">
         <div class="sidebar-toggle me-2">
             <i class="fas fa-bars"></i>
         </div>
         {{-- 
         <div class="search-container">
             <i class="fas fa-search"></i>
             <input type="text" placeholder="Buscar...">
         </div>
         --}}
     </div>

     <div class="topbar-right">
         {{-- <div class="notification-badge me-3">
             <i class="far fa-bell"></i>
             <span class="badge">5</span>
         </div>
         <div class="notification-badge me-4">
             <i class="far fa-envelope"></i>
             <span class="badge">3</span>
         </div> --}}
         <div class="user-info">
             <!--<img src="https://randomuser.me/api/portraits/men/32.jpg" alt="User">-->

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
                     {{-- <a href="#" class="dropdown-item">
                         <i class="fas fa-cog"></i> Configuración
                     </a>
                     <a href="#" class="dropdown-item">
                         <i class="fas fa-bell"></i> Notificaciones
                     </a>
                     <a href="#" class="dropdown-item">
                         <i class="fas fa-lock"></i> Seguridad
                     </a> --}}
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
