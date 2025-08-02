<div id="form-user-modal" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog"
    aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form class="elegant-form">

                @csrf

                <div class="form-header">
                    <h2 id="title-modal">Agregar nuevo usuario</h2>
                    <!--<p>Complete todos los campos requeridos</p>-->
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="name-modal">Nombre *</label>
                        <input type="text" inputmode="text" id="name-modal" name="name" required placeholder="Ingrese su nombre">
                    </div>

                    <div class="form-group">
                        <label for="email-modal">Correo Electrónico *</label>
                        <input type="email" inputmode="email" id="email-modal" name="email" required placeholder="Ingrese su correo electronico">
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
                        <input type="tel" inputmode="numeric" id="phone-modal" name="phone" placeholder="Ingrese teléfono (solo 10 digitos)">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="role-modal">Rol de usuario *</label>

                        <select name="role" id="role-modal">
                            <option value="none">Escoger rol</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="status-modal">Estatus del usuario *</label>

                        <select name="status" id="status-modal">
                            <option value="none">Escoger rol</option>
                        </select>
                    </div>
                </div>

                <input type="hidden" id="id-modal" value="none">

                <div class="form-actions">
                    <button type="reset" class="btn btn-sm btn-secondary">Limpiar Formulario</button>
                    <button type="button" id="btn-submit-modal" class="btn btn-sm btn-primary">Agregar Usuario</button>
                </div>
            </form>
        </div>
    </div>
</div>
