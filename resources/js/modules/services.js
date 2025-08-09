import {showModal, clearModal, getValuesModal, hideModal} from '../components/modals';
import { createResource, deleteResource, getResource, updateResource, getList } from '../api/apiFetch';
import {customAlert, confirmAction, errorAlert, successAlert} from '../components/alert';
import { insertDataInOptionsArray } from '../utils/insertDataInOptions';
import { showValidationErrors } from '../utils/showValidationErrors';
import { areAllFieldsFilled } from '../components/modals';
import {addRow, deleteRow, updateRow} from "../utils/rows.js";
import {statusListener} from "../utils/Listeners.js";



const idTable = 'serviceTable';
const columns = ['client_name', 'collaborator_name', 'address', 'status', 'scheduled_at', 'completed_at'];
const specialOptions = {status: 'status'};




const serviceFieldsModal = {
    client_id: document.getElementById('client-modal'),
    collaborator_id: document.getElementById('collaborator-modal'),
    address: document.getElementById('address-modal'),
    status: document.getElementById('status-modal'),
    scheduled_at: document.getElementById('scheduled_at-modal'),
    observations: document.getElementById('observations-modal'),
    id: document.getElementById('id-modal')
};

document.addEventListener('DOMContentLoaded', async function() {

    statusListener();

    const clientsData = await getList('users/clients');
    const collaboratorsData = await getList('users/collaborators');

    insertDataInOptionsArray(serviceFieldsModal.client_id, clientsData.data, 'cliente');
    insertDataInOptionsArray(serviceFieldsModal.collaborator_id, collaboratorsData.data, 'colaborador');
});

document.getElementById('serviceTable').addEventListener('click', function(e) {
    const btn = e.target.closest('.action-btn');
    if (!btn) return;

    const id = btn.getAttribute('data-id');
    const action = btn.getAttribute('data-action');

    switch (action) {
        case 'edit':
            showEditServiceModal(id);
            break;
        case 'delete':
            deleteServiceAction(id);
            break;
    }
});




function showCreateServiceModal() {

    clearModal(serviceFieldsModal);

    const button = document.getElementById('btn-submit-modal');
    const title = document.getElementById('title-modal');

    title.textContent = 'Crear nuevo servicio';
    button.textContent = 'Crear servicio';

    serviceFieldsModal.status.disabled = true;
    serviceFieldsModal.status.value = 'pendiente';

    button.onclick = addService;
    showModal('form-service-modal');
}




async function showEditServiceModal(id) {

    clearModal(serviceFieldsModal);

    const button = document.getElementById('btn-submit-modal');
    const title = document.getElementById('title-modal');

    title.textContent = 'Actualizar servicio';
    button.textContent = 'Actualizar servicio';

    const response = await getResource(id, 'services');
    // console.log(response);

    for (let key in serviceFieldsModal) {
        serviceFieldsModal[key].value = response.service[key] ?? '';
    }

    serviceFieldsModal.status.disabled = false;

    button.onclick = editService;
    showModal('form-service-modal');
}





async function addService() {

    const serviceData = getValuesModal(serviceFieldsModal);
    console.log(serviceData);

    if (areAllFieldsFilled(serviceData)) {
        return;
    }

    const response = await createResource(serviceData, 'services', csrfToken);

    if (response.errors) {
        showValidationErrors(response.errors);
        throw new Error('Validation errors occurred');
    }

    if (response.error) {
        customAlert({ title: 'Error al crear servicio', text: response.message, icon: 'error' });
        return;
    }

    customAlert({ title: 'Servicio creado', text: response.message, icon: 'success' });
    addRow(response.service, idTable, columns, specialOptions);
    hideModal('form-service-modal');
    //location.reload();
}

async function editService() {

    const serviceData = getValuesModal(serviceFieldsModal);

    if (areAllFieldsFilled(serviceData)) {
        return;
    }

    console.log(serviceData);

    const response = await updateResource(serviceData, serviceData.id, 'services');

    console.log(response);

    if (response.errors) {
        showValidationErrors(response.errors);
        throw new Error('Validation errors occurred');
    }

    if (response.error) {
        customAlert({ title: 'Error al actualizar servicio', text: response.message, icon: 'error' });
        return;
    }

    const idRow = `row-${idTable}-${serviceData.id}`;

    customAlert({ title: 'Servicio actualizado', text: response.message, icon: 'success' });
    updateRow(response.service, idRow, columns, specialOptions);
    hideModal('form-service-modal');
}

async function deleteServiceAction(id) {
    const idRow = `row-serviceTable-${id}`;

    const responseUser = await confirmAction({
        title: '¿Quieres eliminar este servicio?',
        text: 'Una vez que lo elimines no lo podras recuperar',
        icon: 'warning',
        action: 'Eliminar'
    });

    if (!responseUser.isConfirmed)
    {
        return;
    }

    const response = await deleteResource(id, 'services');


    if (response.error) {
        errorAlert({title: 'HUbo un error', text: response.message});
        return;
    }

    successAlert({title: 'Eliminado', text: response.message});
    deleteRow('row-serviceTable-' + id);
}

window.showCreateServiceModal = showCreateServiceModal;
