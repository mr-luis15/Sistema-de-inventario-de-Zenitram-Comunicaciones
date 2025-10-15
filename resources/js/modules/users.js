
import { showValidationErrors } from "../utils/showValidationErrors.js";
import { addRow, deleteRow, updateRow } from "../utils/rows.js"
import { insertDataInOptions } from "../utils/insertDataInOptions.js";
import { phoneListener, statusListener } from "../utils/Listeners.js";
import {customAlert, confirmAction, errorAlert} from "../components/alert.js";
import {showModal, hideModal, getValuesModal, clearModal, areAllFieldsFilled} from "../components/modals.js";
import { roleUsers, statusUsers, userFieldsModal } from "../data/usersData.js";
import {phonePrefixes} from "../utils/phonePrefixes.js";
import {createResource, updateResource, deleteResource, getResource} from "../api/apiFetch.js";


const module = 'users';
const idTable = 'userTable';
const columns = ['name', 'email', 'status', 'prefix', 'phone', 'role'];
const specialOptions = { status: 'status', phone: 'phone' };
const button = document.getElementById('btn-submit-modal')
const title = document.getElementById('title-modal');
const idModal = 'form-user-modal';


const closeModalBtn = document.getElementById('btn-close-modal');

if (closeModalBtn)
{
    closeModalBtn.addEventListener('click', function () {
        hideModal('form-user-modal');
    });
}


document.addEventListener('DOMContentLoaded', () => {

    phoneListener();
    statusListener();

    
    insertDataInOptions(userFieldsModal.status, statusUsers, 'estatus');
    insertDataInOptions(userFieldsModal.prefix, phonePrefixes, 'prefijo');
    insertDataInOptions(userFieldsModal.role, roleUsers, 'rol');
    
});



document.getElementById(idTable).addEventListener('click', function (e) {
    const btn = e.target.closest('.action-btn');
    if (!btn) return;

    const id = btn.getAttribute('data-id');
    const action = btn.getAttribute('data-action');

    switch (action)
    {
        case 'edit':
            showEditUserModal(id);
            break;
        case 'delete':
            deleteUserAction(id);
            break;
    }
});







export function showCreateUserModal()
{
    clearModal(userFieldsModal);

    title.textContent = 'Agregar nuevo usuario';
    button.textContent = 'Registrar usuario';
    button.onclick = addUser;

    showModal(idModal);
}

window.showCreateUserModal = showCreateUserModal;





export async function showEditUserModal(id)
{
    const data = await getResource(id, module);

    for (let key in userFieldsModal) {
        userFieldsModal[key].value = data[key];
    }

    title.innerText = 'Actualizar datos';
    button.innerText = 'Actualizar datos';
    button.onclick = updateUserAction;

    showModal(idModal);
}

window.showEditUserModal = showEditUserModal;





async function updateUserAction() {

    const userData = getValuesModal(userFieldsModal);

    if (areAllFieldsFilled(userData)) {
        return;
    }

    const response = await updateResource(userData, userData.id, module);

    // console.log(response);

    if (response.errors) {

        if (typeof (response.errors) === 'string') {
            customAlert({ title: 'Error', text: response.errors, icon: 'error' });
        }

        showValidationErrors(response.errors);
        return;
    }

    if (response.error) {
        customAlert({ title: 'Error', text: response.message, icon: 'error' });
        throw new Error(response.message);
    }

    customAlert({ title: 'Actualizado', text: response.message, icon: 'success' });

    const idRow = `row-userTable-${userData.id}`;

    updateRow(response.user, idRow, columns, specialOptions);
    hideModal(idModal);
}








async function deleteUserAction(id) {

    const userResponse = await confirmAction({
        title: 'Eliminar usuario',
        text: 'No podras recuperarlo',
        icon: 'warning',
        action: 'Eliminar'
    });

    if (!userResponse.isConfirmed) {
        return;
    }

    const response = await deleteResource(id, module);

    console.log(response);

    if (response.errors)
    {
        if (Object.keys(response.errors).length === 1 && response.errors.user.length === 1)
        {
            errorAlert({title: 'Error', text: response.errors.user[0]});
            return;
        }

        showValidationErrors(response.errors);
        return;
    }


    if (response.status >= 500 && response.status <= 599)
    {
        errorAlert({title: 'Error', text: 'Hubo un error inesperado'});
        return;
    }


    if (response.status === 404)
    {
        errorAlert({title: 'No encontrado', text: 'El usuario no fue encontrado'});
        return;
    }


    if (response.error) {
        customAlert({title: 'Error', text: response.message, icon: 'error'});
        return;
    }

    customAlert({title: 'Eliminado', text: response.message, icon: 'success'});

    const idRow = `row-${idTable}-${id}`;

    deleteRow(idRow);
}







export async function addUser()
{
    const userData = getValuesModal(userFieldsModal);

    if (areAllFieldsFilled(userData)) {
        return;
    }

    const response = await createResource(userData, module, csrfToken);

    if (response.errors) {
        showValidationErrors(response.errors);
        return;
    }

    if (response.error) {
        customAlert({ title: 'Error', text: response.message, icon: 'error' });
        return;
    }

    customAlert({ title: 'Éxito', text: response.message, icon: 'success' });

    addRow(response.user, idTable, columns, specialOptions, 'users');
    hideModal(idModal);
}

