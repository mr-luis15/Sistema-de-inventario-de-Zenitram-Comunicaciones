<div id="form-category-modal" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog"
    aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form class="elegant-form">

                @csrf

                <div class="form-header">
                    <h2 id="title-modal">Agregar nueva categoria</h2>
                    <!--<p>Complete todos los campos requeridos</p>-->
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="name-modal">Nombre *</label>
                        <input type="text" inputmode="text" id="name-modal" name="name" required
                            placeholder="Ingrese el nombre">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="description-modal">Descripción *</label>
                        <textarea name="description" id="description-modal" placeholder="Escribe la descripcion de la nueva categoria" cols="30" rows="10"></textarea>
                    </div>
                </div>

                <input type="hidden" id="id-modal" value="none">

                <div class="form-actions">
                    <button type="button" id="btn-close-modal" class="update-btn-danger">Cancelar</button>
                    <button type="button" id="btn-submit-modal" class="update-btn">Registrar
                        Categoria</button>
                </div>
            </form>
        </div>
    </div>
</div>
