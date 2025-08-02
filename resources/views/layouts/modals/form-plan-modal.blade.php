<div id="form-plan-modal" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog"
    aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form class="elegant-form">

                @csrf

                <div class="form-header">
                    <h2 id="title-modal">Agregar nuevo plan</h2>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="name-modal">Nombre *</label>
                        <input type="text" inputmode="text" id="name-modal" name="name" required
                            placeholder="Ingrese el nombre">
                    </div>

                    <div class="form-group">
                        <label for="price-modal">Precio *</label>
                        <input type="number" inputmode="numeric" id="price-modal" name="price" required
                            placeholder="Ingrese el precio mensual">
                    </div>

                    <div class="form-group">
                        <label for="speed-modal">Veocidad *</label>
                        <input type="number" inputmode="numeric" id="speed-modal" name="speed" required
                               placeholder="Velocidad en MB">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="description-modal">Descripción *</label>
                        <textarea name="description" id="description-modal" placeholder="Escriba la descripción del la nuevo plan" cols="30" rows="10"></textarea>
                    </div>
                </div>

                <input type="hidden" id="id-modal" value="none">

                <div class="form-actions">
                    <button type="reset" class="btn btn-sm btn-secondary">Limpiar Formulario</button>
                    <button type="button" id="btn-submit-modal" class="btn btn-sm btn-primary">Agregar
                        Plan</button>
                </div>
            </form>
        </div>
    </div>
</div>
