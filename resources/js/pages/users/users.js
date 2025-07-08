// Utils
import { phoneFormated } from "../../utils/phoneFormated";
import { showSpanStatus } from "../../utils/showStatusSpan";
import { showValidationErrors } from "../../utils/showValidationErrors.js";
import { addRow, deleteRow, updateRow } from "../../utils/rows.js"

// Components
import { customAlert, deleteAction } from "../../components/alert";
import { showModal, hideModal } from "../../components/modals";

// Fetch functions
import { getUser, deleteUser, createUser, updateUser } from "../../api/users";

// Arrays for modals
import { userFields, roleUsers, phonePrefixes, statusUsers, userFieldsModal } from "./data.js"




function insertDataInOptions(select, data) {
    select.innerHTML = '';
    for (let key in data) {
        const option = document.createElement('option');
        option.value = data[key];
        option.innerText = key;
        select.appendChild(option);
    }
}





export async function addUser() {

    const userData = {
        name: userFieldsModal.name.value,
        email: userFieldsModal.email.value,
        phone: userFieldsModal.phone.value,
        role: userFieldsModal.role.value,
        prefix: userFieldsModal.prefix.value,
        status: userFieldsModal.status.value
    };

    const response = await createUser(userData, csrfToken);

    //console.log(response.user);
    //console.log(typeof(response.user));

    if (response.errors) {

        showValidationErrors(response.errors);
        throw new Error('Errores de validacion');
    }

    if (response.error) {
        customAlert({ title: 'Error', text: response.message, icon: 'error' });
    }

    customAlert({ title: 'Éxito', text: response.message, icon: 'success' });
    addRow(response.user, 'userTable');
    hideModal('form-user-modal');
}

window.addUser = addUser;




export function showCreateUserModal() {

    const button = document.getElementById('btn-submit-user-modal');

    for (let key in userFieldsModal) {
        if (!(userFieldsModal[key] instanceof HTMLSelectElement)) {
            userFieldsModal[key].value = '';
        } else {
            switch (userFieldsModal[key].id) {
                case 'role-modal':
                    insertDataInOptions(userFieldsModal[key], roleUsers);
                    break;
                case 'prefix-modal':
                    insertDataInOptions(userFieldsModal[key], phonePrefixes);
                    break;
                case 'status-modal':
                    insertDataInOptions(userFieldsModal[key], statusUsers);
                    break;
            }
        }
    }

    document.getElementById('title-modal').innerText = "Agregar nuevo usuario";
    document.getElementById('btn-submit-user-modal').innerText = "Crear";
    button.onclick = addUser;

    showModal('form-user-modal');

}

window.showCreateUserModal = showCreateUserModal;





export async function showEditUserModal(id) {

    const button = document.getElementById('btn-submit-user-modal')
    const data = await getUser(id);

    for (let key in userFieldsModal) {

        const button = document.getElementById('btn-submit-user-modal');
        /*
        console.log(`input: ${key}`);
        console.log(`dato de usuario: ${data[key]}`);
        console.log('-------------------------------');
        */

        if (!(userFieldsModal[key] instanceof HTMLSelectElement)) {
            userFieldsModal[key].value = data[key];
        } else {
            switch (userFieldsModal[key].id) {
                case 'role-modal':
                    insertDataInOptions(userFieldsModal[key], roleUsers);
                    userFieldsModal[key].value = data[key];
                    break;
                case 'prefix-modal':
                    insertDataInOptions(userFieldsModal[key], phonePrefixes);
                    userFieldsModal[key].value = data[key];
                    break;
                case 'status-modal':
                    insertDataInOptions(userFieldsModal[key], statusUsers);
                    userFieldsModal[key].value = data[key];
                    break;
            }
        }
    }

    document.getElementById('title-modal').innerText = "Actualizar datos";
    document.getElementById('btn-submit-user-modal').innerText = "Acualizar datos";
    
    // Si uso updateUserAction() con los parentesis, 
    // entonces la funcion se ejecutará inmetiatamente
    // en cambio si solo escribo el nombre se ejecutara 
    // cuando presione el boton
    button.onclick = updateUserAction; 

    showModal('form-user-modal');

}

window.showEditUserModal = showEditUserModal;





async function updateUserAction() {

    const userData = {
        name: userFieldsModal.name.value,
        email: userFieldsModal.email.value,
        phone: userFieldsModal.phone.value,
        role: userFieldsModal.role.value,
        prefix: userFieldsModal.prefix.value,
        status: userFieldsModal.status.value,
        id: userFieldsModal.id.value
    };

    const response = await updateUser(userData, userData['id']);
    console.log(response);

    if (response.errors) {
        showValidationErrors(response.errors);
        throw new Error('Error de validacion al modificar datos d eun ususario');
    }

    if (response.error) {
        customAlert({title: 'Error', text: response.message, icon: 'error'});
        return;
    }

    customAlert({title: 'Actualizado', text: response.message, icon: 'success'});
    updateRow(response.user, response.user.id);
    hideModal('form-user-modal');
}










async function viewUserAction(id) {

    //const id = button.getAttribute('data-user-id');
    const route = document.getElementById('route-email-user');
    const data = await getUser(id);

    for (const key in userFields) {
        if (data[key]) {
            userFields[key].innerText = data[key];
            if (key === 'status') {
                showSpanStatus(data[key].trim(), userFields[key]);
            }
        }
    }

    route.href = `/email/${id}`;
    userFields.phone.innerText = phoneFormated(userFields['phone']);

    showModal('userModal');
}

//window.viewUser = viewUser;







/**
 * Listener para escuchar los 
 * botones de eliminar usuarios
 */



document.addEventListener('click', function (e) {
    const btn = e.target.closest('.action-btn');
    if (!btn) return;

    if (btn.classList.contains('delete-user-button')) {
        deleteUserAction(btn.getAttribute('data-user-id'));
    }

    else if (btn.classList.contains('view-user-button')) {
        viewUserAction(btn.getAttribute('data-user-id'));
    }

    else if (btn.classList.contains('edit-user-button')) {
        showEditUserModal(btn.getAttribute('data-user-id'));
    }
});



async function deleteUserAction(userId) {
    //const userId = button.getAttribute('data-user-id');
    //if (!userId) return;

    //button.disabled = true;

    const userResponse = await deleteAction({
        title: 'Eliminar usuario',
        text: 'No podras recuperarlo',
        icon: 'warning'
    });

    if (!userResponse.isConfirmed) {
        //button.disabled = false;
        return;
    }

    const response = await deleteUser(userId);

    if (response.error) {
        customAlert({
            title: 'Error',
            text: response.message,
            icon: 'error'
        });
        return;
    }

    customAlert({
        title: 'Eliminado',
        text: response.message,
        icon: 'success'
    });

    deleteRow(userId);
    return;
}










/**
 * Listener para mostrar los status por colores
 */
document.addEventListener('DOMContentLoaded', function () {

    // Listener para marcar loss status de los usuarios 
    const statusSpan = document.querySelectorAll('.status-badge');

    statusSpan.forEach(span => {
        const textStatus = span.textContent.trim();
        showSpanStatus(textStatus, span);
    });

    // Listener para dar formaato a los telefonos de los usuarios
    const phoneTd = document.querySelectorAll('.phone-td');

    phoneTd.forEach(td => {
        td.innerText = phoneFormated(td);
    })
});
