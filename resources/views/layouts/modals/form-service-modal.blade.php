<div id="form-service-modal" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog"
     aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form class="elegant-form">

                @csrf

                <div class="form-header">
                    <h2 id="title-modal">Agregar nuevo servicio</h2>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="cliente-modal">Escoger cliente *</label>
                        <select name="cliente-modal" id="cliente-modal">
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
                        <label for="service-number-modal">Número de servicio *</label>
                        <input id="service-number-modal" placeholder="El número de servicio se generará automaticamente" disabled>
                    </div>

                    <div class="form-group">
                        <label for="status-modal">Estatus *</label>
                        <select name="status-modal" id="status-modal" disabled>
                            <option value="none">Escoger estatus</option>
                        </select>
                    </div>
                </div>

                <input type="hidden" id="id-modal">

                <div class="form-actions">
                    <button type="reset" class="btn btn-sm btn-secondary">Limpiar Formulario</button>
                    <button type="button" id="btn-submit-modal" class="btn btn-sm btn-primary">Agregar Producto</button>
                </div>
            </form>
        </div>
    </div>
</div>
