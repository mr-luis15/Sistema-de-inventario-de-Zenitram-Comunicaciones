<div id="form-supplier-modal" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog"
    aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form class="elegant-form">

                @csrf

                <div class="form-header">
                    <h2 id="title-modal">Agregar nuevo provedor</h2>
                    <!--<p>Complete todos los campos requeridos</p>-->
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="name-modal">Nombre *</label>
                        <input type="text" inputmode="text" id="name-modal" name="name" required
                            placeholder="Ingrese el nombre">
                    </div>

                    <div class="form-group">
                        <label for="email-modal">Correo Electrónico *</label>
                        <input type="email" inputmode="email" id="email-modal" name="email" required
                            placeholder="Ingrese el correo electronico">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="role-modal">Prefijo telefonico *</label>

                        <select name="prefix" id="prefix-modal">
                            <option value="none">Escoger prefijo</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="phone-modal">Teléfono</label>
                        <input type="tel" inputmode="numeric" id="phone-modal" name="phone"
                            placeholder="Ingrese teléfono (solo 10 digitos)">
                    </div>
                </div>



                <div class="form-row">
                    <div class="form-group">
                        <label for="country-modal">Pais *</label>

                        <input type="text" inputmode="text" id="country-modal" name="country"
                            placeholder="Ingrese su pais" required>
                    </div>
                    <div class="form-group">
                        <label for="state-modal">Estado *</label>

                        <input type="text" inputmode="text" id="state-modal" name="state"
                            placeholder="Ingrese su estado" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="address-modal-modal">Ciudad *</label>

                        <input type="text" inputmode="text" id="city-modal" name="city"
                            placeholder="Ingrese su ciudad">

                    </div>
                    <div class="form-group">
                        <label for="address-modal-modal">Direccion *</label>

                        <input type="text" inputmode="text" id="address-modal" name="address"
                            placeholder="Ingrese su dirección">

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
