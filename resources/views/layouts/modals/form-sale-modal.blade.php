<div id="form-sale-modal" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog"
     aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form class="elegant-form">

                @csrf

                <div class="form-header">
                    <h2 id="title-modal">Agregar venta</h2>
                    <!--<p>Complete todos los campos requeridos</p>-->
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="client-modal">Cliente *</label>

                        <select name="client" id="client-modal">
                            <option value="none">Escoger cliente</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="product-modal">Producto *</label>

                        <select name="product" id="product-modal">
                            <option value="none">Escoger producto</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="quantity-modal">Cantidad *</label>

                        <input type="number" inputmode="numeric" id="quantity-modal" name="quantity"
                               placeholder="Ingrese la cantidad">
                    </div>

                    <div class="form-group">
                    </div>
                </div>


                <input type="hidden" id="id-modal" value="none">

                <div class="form-actions">
                    <button type="reset" class="btn btn-sm btn-secondary">Limpiar Formulario</button>
                    <button type="button" id="btn-submit-modal" class="btn btn-sm btn-primary">Agregar
                        Provedor</button>
                </div>
            </form>
        </div>
    </div>
</div>
