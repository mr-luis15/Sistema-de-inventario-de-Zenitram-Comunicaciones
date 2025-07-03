<!-- Modal -->
<div class="modal fade user-modal" id="userModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-user-circle me-2"></i>Perfil de Usuario</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center pb-4">
                <div class="user-avatar rounded-circle d-flex align-items-center justify-content-center">
                    <i class="fas fa-user fa-3x text-primary"></i>
                </div>

                <h3 class="mb-3" id="name-user"></h3>
                <p class="text-muted mb-4" id="role-title"></p>

                <div class="container">

                    <div class="row user-detail">
                        <div class="col-4 detail-label">Email</div>
                        <p class="col-8 detail-value text-start" id="email-user"></p>
                    </div>

                    <div class="row user-detail">
                        <div class="col-4 detail-label">Prefijo</div>
                        <p class="col-8 detail-value text-start" id="prefix-user"></p>
                    </div>

                    <div class="row user-detail">
                        <div class="col-4 detail-label">Teléfono</div>
                        <p class="col-8 detail-value text-start" id="phone-user"></p>
                    </div>
                    <div class="row user-detail">
                        <div class="col-4 detail-label">Rol</div>
                        <p class="col-8 detail-value text-start" id="role-user"></p>
                    </div>

                    <div class="row user-detail">
                        <div class="col-4 detail-label">Estatus</div>
                        <p class="col-8 detail-value text-start"><span id="status-user"
                                class="status-badge"></span>
                        </p>
                    </div>
                </div>

            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Cerrar</button>
                <a id="route-email-user" class="btn btn-primary">Enviar Mensaje</a>
            </div>
            
        </div>
    </div>
</div>
