import { errorAlert, successAlert, confirmAction } from "../components/alert";
import { phoneListener } from "../utils/Listeners";
import { showValidationErrors } from "../utils/showValidationErrors";
import { createResource } from "../api/apiFetch.js";
import { areAllFieldsFilled, getValuesModal } from "../components/modals.js";


const passwordFields = {
    current_password: document.getElementById('current_password'),
    new_password: document.getElementById('new_password'),
    new_password_confirmation: document.getElementById('new_password_confirmation')
}


const module = 'profile';
const sendPasswordButton = document.getElementById('send-password');
const logoutForm = document.getElementById('logout-form');


document.addEventListener('DOMContentLoaded', function () {
    phoneListener();
});


sendPasswordButton.addEventListener('click', function () {
    changePassword();
});


async function changePassword() {


    const passwordsData = getValuesModal(passwordFields);


    if (areAllFieldsFilled(passwordsData)) {
        return;
    }


    const userResponse = await confirmAction({
        title: '¿Quieres cambiar tu contraseña?',
        text: 'Si se cambia con exito se cerrará sesión automáticamente.',
        icon: 'warning',
        action: 'Cambiar contraseña'
    });


    if (!userResponse.isConfirmed) {
        return;
    }

    /**
     * Aqui utilizó createResource porque este
     * envia los datos por método POST y lo necesito
     * para enviar los datos de las contraseñas
     */
    const response = await createResource(passwordsData, module, csrfToken);

    // console.log(response);

    if (response.errors)
    {
        showValidationErrors(response.errors);
        throw new Error('Errores de validacion');
    }


    if (response.error) {
        errorAlert({title: 'Error', text: response.message})
        return;
    }

    if (response.status >= 400)
    {
        errorAlert({title: 'Error', text: 'Hubo un error inespedado'});
        return;
    }


    successAlert({title: 'Contraseña modificada con éxito', text: response.message});


    setTimeout(() => {
        logoutForm.submit();
        }, "2000"
    );
}

window.changePassword = changePassword;




/**
 * Listener para ver la contraseña
 */
document.querySelectorAll('.toggle-password').forEach(function (icon) {
    icon.addEventListener('click', function () {
        const input = this.previousElementSibling;
        if (input.type === 'password') {
            input.type = 'text';
            this.innerHTML = '<i class="fas fa-eye-slash"></i>';
        } else {
            input.type = 'password';
            this.innerHTML = '<i class="fas fa-eye"></i>';
        }
    });
});
