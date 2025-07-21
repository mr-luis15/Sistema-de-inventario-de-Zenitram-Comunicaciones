import { sendPassword } from "../../api/profile";
import { customAlert } from "../../components/alert";
import { phoneFormated } from "../../utils/phoneFormated"
import { showValidationErrors, closeErrorBox } from "../../utils/showValidationErrors";
import { confirmAction } from "../../components/alert";




addEventListener('click', function (e) {

    const button = e.target.closest('#send-password');
    if (!button) return;
    changePassword();

});



async function changePassword() {


    const userResponse = await confirmAction({
        title: '¿Quieres cambiar tu contraseña?',
        text: 'Si se cambia con exito se cerrará sesión automáticamente y tendrás que volver a iniciar con tu nueva contraseña',
        icon: 'warning',
        action: 'Cambiar contraseña'
    });

    if (!userResponse.isConfirmed) {
        return;
    }

    const logoutForm = document.getElementById('logout-form');
    const response = await sendPassword();

    if (response.errors) {

        showValidationErrors(response.errors);
        setTimeout(() => {
            closeErrorBox();
        }, "3000");

        throw new Error('Errores de validacion');
    }

    if (response.error) {
        customAlert({ title: 'Error', text: response.message, icon: 'error' });
        throw new Error('Hubo un error');
    }

    customAlert({ title: 'Exito', text: response.message, icon: 'success' });

    setTimeout(() => {
        logoutForm.submit();
    }, "2000");

}

window.changePassword = changePassword;






/**
 * Listener para darle formato al telefono
 */
document.addEventListener('DOMContentLoaded', function () {

    const phone = document.getElementById('phone-info');
    phone.textContent = phoneFormated(phone);

});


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