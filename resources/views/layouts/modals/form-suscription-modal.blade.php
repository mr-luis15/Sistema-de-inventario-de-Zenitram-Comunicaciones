<div id="form-suscription-modal" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog"
     aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form class="elegant-form">

                @csrf

                <div class="form-header">
                    <h2 id="title-modal">Agregar nueva suscripción</h2>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="client-modal">Escoger cliente *</label>
                        <select name="client-modal" id="client-modal">
                            <option value="none">Escoger cliente</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="plan-modal">Escoger plan *</label>
                        <select name="plan-modal" id="plan-modal">
                            <option value="none">Escoger plan</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="suscription-number-modal">Número de suscriptión *</label>
                        <input id="suscription-number-modal" placeholder="El número de servicio se generará automáticamente" value="none" disabled>
                    </div>

                    <div class="form-group">
                        <label for="status-modal">Estatus *</label>
                        <select name="status-modal" id="status-modal" disabled>
                            <option value="none">Escoger estatus</option>
                        </select>
                    </div>
                </div>

                <input type="hidden" id="id-modal" value="none">

                <div class="form-actions">
                    <button type="reset" class="btn btn-sm btn-secondary">Limpiar Formulario</button>
                    <button type="button" id="btn-submit-modal" class="btn btn-sm btn-primary">Agregar Producto</button>
                </div>
            </form>
        </div>
    </div>
</div>
