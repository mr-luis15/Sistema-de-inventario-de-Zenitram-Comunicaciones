<div id="form-service-modal" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="title-modal">Nuevo Servicio</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form class="elegant-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="client-modal">Cliente *</label>
                        <select id="client-modal" name="client_id" required>
                            <option class="option-default" value="none">Seleccionar cliente</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="collaborator-modal">Colaborador</label>
                        <select id="collaborator-modal" name="collaborator_id">
                            <option class="option-default" value="none">Seleccionar colaborador</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="address-modal">Dirección *</label>
                        <input type="text" id="address-modal" name="address" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="scheduled_at-modal">Fecha programada *</label>
                        <input type="date" id="scheduled_at-modal" name="scheduled_at" required>
                    </div>
                    <div class="form-group">
                        <label for="status-modal">Estado *</label>
                        <select id="status-modal" name="status" required>
                            <option value="none">Escoger estatus</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="completado">Completado</option>
                            <option value="cancelado">Cancelado</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="observations-modal">Observaciones</label>
                        <textarea id="observations-modal" name="observations" rows="3"></textarea>
                    </div>
                </div>
                <input type="hidden" id="id-modal" value="none">
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" id="btn-submit-modal" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
