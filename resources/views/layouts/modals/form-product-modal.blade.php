<div id="form-product-modal" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog"
    aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form class="elegant-form">

                @csrf

                <div class="form-header">
                    <h2 id="title-modal">Agregar nuevo producto</h2>
                    <!--<p>Complete todos los campos requeridos</p>-->
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="name-modal">Nombre *</label>
                        <input type="text" inputmode="text" id="name-modal" name="name" required placeholder="Ingrese el nombre del producto">
                    </div>

                    <div class="form-group">
                        <label for="email-modal">Descripcion *</label>
                        <textarea name="description" id="description-modal" placeholder="Ingrese la descripcion del producto" cols="5" rows="1"></textarea>
                    </div>
                </div>


                <div class="form-row">
                    <div class="form-group">
                        <label for="price-modal">Precio *</label>
                        <input type="number" inputmode="text" id="price-modal" name="price" required placeholder="Ingrese el precio del producto">
                    </div>

                    <div class="form-group">
                        <label for="stock-modal">Stock *</label>
                        <input type="number" inputmode="text" id="stock-modal" name="stock" required placeholder="Ingrese el stock del producto">
                    </div>
                </div>



                <div class="form-row">
                    <div class="form-group">
                        <label for="role-modal">Categoria *</label>
                        <select name="category" id="category-modal">
                            <option class="option-defaul" value="none">Escoger categoria</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="supplier-modal">Provedor *</label>

                        <select name="supplier" id="supplier-modal">
                            <option class="option-defaul" value="none">Escoger provedor</option>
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
