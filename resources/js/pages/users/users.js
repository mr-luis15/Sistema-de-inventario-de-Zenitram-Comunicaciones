import { phoneFormated } from "../../utils/phoneFormated";
import { showSpanStatus } from "../../utils/showStatusSpan";
import { showValidationErrors } from "../../utils/showValidationErrors.js";
import { addRow, deleteRow, updateRow } from "../../utils/rows.js"
import { insertDataInOptions } from "../../utils/insertDataInOptions.js";
import { phonePrefixes } from '../../utils/phonePrefixes.js';
import { phoneListener, statusListener } from "../../utils/Listeners.js";
import { customAlert, confirmAction } from "../../components/alert";
import { showModal, hideModal } from "../../components/modals";
import { getUser, deleteUser, createUser, updateUser } from "../../api/users";
import { userFields, roleUsers, statusUsers, userFieldsModal } from "./data.js"



document.addEventListener('DOMContentLoaded', () => {
    phoneListener();
    statusListener();
});





/**
 * Listener para escuchar los 
 * botones de eliminar usuarios
 */



document.addEventListener('click', function (e) {
    const btn = e.target.closest('.action-btn');
    if (!btn) return;

    if (btn.classList.contains('delete-button')) {
        deleteUserAction(btn.getAttribute('data-id'));
    }

    else if (btn.classList.contains('view-button')) {
        viewUserAction(btn.getAttribute('data-id'));
    }

    else if (btn.classList.contains('edit-button')) {
        showEditUserModal(btn.getAttribute('data-id'));
    }
});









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

    if (response.errors) {
        showValidationErrors(response.errors);
        throw new Error('Errores de validacion');
    }

    if (response.error) {
        customAlert({ title: 'Error', text: response.message, icon: 'error' });
    }

    customAlert({ title: 'Éxito', text: response.message, icon: 'success' });

    const data = response.user;
    const idTable = 'userTable';
    const columns = ['name', 'email', 'status', 'phone', 'role'];
    const specialOptions = {status: 'status', phone: 'phone'};

    addRow(data, idTable, columns, specialOptions);
    hideModal('form-user-modal');
}

window.addUser = addUser;




export function showCreateUserModal() {

    const button = document.getElementById('btn-submit-modal');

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
    document.getElementById('btn-submit-modal').innerText = "Crear";
    button.onclick = addUser;

    showModal('form-user-modal');
}

window.showCreateUserModal = showCreateUserModal;





export async function showEditUserModal(id) {

    const button = document.getElementById('btn-submit-modal')
    const data = await getUser(id);

    for (let key in userFieldsModal) {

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
    document.getElementById('btn-submit-modal').innerText = "Actualizar datos";
    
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


    const data = response.user;
    const idRow = `row-userTable-${data.id}`;
    const columns = ['name', 'email', 'status', 'phone', 'role'];
    const specialOptions = {status: 'status', phone: 'phone'};


    updateRow(data, idRow, columns, specialOptions);
    hideModal('form-user-modal');
}










async function viewUserAction(id) {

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




async function deleteUserAction(userId) {

    const userResponse = await confirmAction({
        title: 'Eliminar usuario',
        text: 'No podras recuperarlo',
        icon: 'warning',
        action: 'Eliminar'
    });

    if (!userResponse.isConfirmed) {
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

    const idRow = `row-userTable-${userId}`;
    deleteRow(idRow);
    return;
}



