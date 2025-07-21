@extends('layouts.main')

@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection

@section('title', 'Enviar email')

@section('content')

@include('layouts.menu')

@include('layouts.topbar')

    <div id="main-content">
        <div class="email-form-container">
            <div class="email-header">
                <h2><i class="fas fa-envelope-open-text"></i> Correo electronico</h2>
                <p>Puedes enviarle un correo a cualquier usuario en tu empresa</p>
            </div>

            <form id="internalEmailForm">

                @if (isset($usersData))

                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-users"></i> Destinatarios
                        </div>

                        <div class="checkbox-group">
                            <div class="checkbox-item">
                                <input type="checkbox" id="allEmployees" name="recipients" value="all">
                                <label for="allEmployees">Todos los colaboradores</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="department1" name="recipients" value="marketing">
                                <label for="department1">Solo a un colaborador</label>
                            </div>
                        </div>
                    </div>

                @endif

                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-edit"></i> Contenido del mensaje
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="subject">Asunto</label>
                            <input type="text" id="subject" name="subject" class="form-input"
                                placeholder="Título del mensaje" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="priority">Usuario seleccionado</label>

                            @if (isset($usersData))

                                <select id="priority" name="priority" class="form-select" required>

                                    @foreach ($usersData as $user)
                                        <option value="{{ $user->email }}"><span
                                                class="priority-indicator priority-normal"></span>
                                            {{ implode(' | ', [$user->name, $user->email]) }}
                                        </option>
                                    @endforeach

                                </select>

                            @elseif (isset($user))
                                
                                <select id="priority" name="priority" class="form-select" required>
                                    <option value="{{ $user->email }}"><span
                                            class="priority-indicator priority-normal"></span>
                                        {{ implode(' | ', [$user->name, $user->email]) }}
                                    </option>
                                </select>

                            @else

                                <select id="priority" name="priority" class="form-select" required>
                                    <option value="non-user"><span class="priority-indicator priority-normal"></span>
                                        Usuario no encontrado
                                    </option>
                                </select>

                            @endif


                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="message">Mensaje</label>
                        <textarea id="message" name="message" class="form-textarea"
                            placeholder="Escribe tu correo electronico" required></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="attachment">Adjuntar archivo</label>
                        <input type="file" id="attachment" name="attachment" class="form-input">
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-bell"></i> Opciones de envío
                    </div>

                    <div class="form-row">
                        <div class="checkbox-item" style="width: 100%;">
                            <input type="checkbox" id="confirmation" name="confirmation" checked>
                            <label for="confirmation">Solicitar confirmación de lectura</label>
                        </div>
                    </div>
                </div>

                <div class="submit-section">
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i> Enviar correo electronico
                    </button>
                </div>
            </form>

        </div>
    </div>

@section('script')
    
    <script>
        document.getElementById('internalEmailForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Mostrar mensaje de confirmación
            const confirmationMessage = document.createElement('div');
            confirmationMessage.innerHTML = `
                <div style="position: fixed; top: 20px; right: 20px; background: #e8f4ff; border: 1px solid #2a5db0; 
                    border-radius: 8px; padding: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); z-index: 1000;
                    display: flex; align-items: center;">
                    <i class="fas fa-check-circle" style="color: #2a5db0; font-size: 24px; margin-right: 15px;"></i>
                    <div>
                        <h3 style="margin: 0 0 5px; color: #1a3a6c;">Mensaje enviado</h3>
                        <p style="margin: 0; color: #5a6b8c;">Tu comunicación ha sido enviada a los empleados</p>
                    </div>
                </div>
            `;

            document.body.appendChild(confirmationMessage);

            // Eliminar el mensaje después de 5 segundos
            setTimeout(() => {
                confirmationMessage.remove();
                this.reset();
            }, 5000);
        });

        // Manejar la selección de "Todos los empleados"
        document.getElementById('allEmployees').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('input[name="recipients"]:not(#allEmployees)');

            if (this.checked) {
                checkboxes.forEach(checkbox => {
                    checkbox.checked = false;
                    checkbox.disabled = true;
                    checkbox.closest('.checkbox-item').style.opacity = '0.6';
                });
            } else {
                checkboxes.forEach(checkbox => {
                    checkbox.disabled = false;
                    checkbox.closest('.checkbox-item').style.opacity = '1';
                });
            }
        });
    </script>

@endsection

@endsection
