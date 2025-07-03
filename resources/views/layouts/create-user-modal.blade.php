<div id="create-user-modal" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog"
    aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form class="elegant-form">
                <div class="form-header">
                    <h2 id="title-modal">Agregar Nuevo Usuario</h2>
                    <p>Complete todos los campos requeridos</p>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="name-modal">Nombre *</label>
                        <input type="text" id="name-modal" name="nombre" required placeholder="Ingrese nombre">
                    </div>

                    <div class="form-group">
                        <label for="email-modal">Correo Electrónico *</label>
                        <input type="email" id="email-modal" name="email" required placeholder="ejemplo@dominio.com">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="phone-modal">Teléfono</label>
                        <input type="tel" id="phone-modal" name="telefono" placeholder="Ingrese teléfono">
                    </div>

                    <div class="form-group">
                        <label for="role-modal">Rol de Usuario *</label>

                        <input type="text" id="role-modal">
                        <!--
                        <select id="rol" name="rol" required>
                            <option value="" disabled selected>Seleccione un rol</option>
                            <option value="admin">Administrador</option>
                            <option value="editor">Editor</option>
                            <option value="usuario">Usuario Estándar</option>
                            <option value="invitado">Invitado</option>
                        </select> -->
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="contrasena">Contraseña *</label>
                        <input type="password" id="contrasena" name="contrasena" required
                            placeholder="Cree una contraseña segura">
                    </div>

                    <div class="form-group">
                        <label for="confirmar-contrasena">Confirmar Contraseña *</label>
                        <input type="password" id="confirmar-contrasena" name="confirmar-contrasena" required
                            placeholder="Repita la contraseña">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="reset" class="btn-modal btn-reset">Limpiar Formulario</button>
                    <button type="submit" id="btn-create-user" class="btn-modal btn-submit">Agregar Usuario</button>
                </div>
            </form>
        </div>
    </div>
</div>
