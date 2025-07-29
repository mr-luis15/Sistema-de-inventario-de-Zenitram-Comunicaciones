import {statusListener, tagElement} from "../utils/Listeners.js";
import {clearModal, showModal, getValuesModal, hideModal} from "../components/modals.js";
import { serviceFieldsModal } from "../data/serviceData.js";
import {insertDataInOptions, insertDataInOptionsArray} from "../utils/insertDataInOptions.js";
import { getPlans } from "../api/plans.js";
import { getClientsWithOutService } from "../api/users.js";
import {createService, deleteService, getService, updateService} from "../api/services.js";
import {confirmAction, errorAlert, successAlert} from "../components/alert.js";
import {addRow, deleteRow, updateRow} from "../utils/rows.js";
import {showValidationErrors} from "../utils/showValidationErrors.js";
import {statusUsers} from "../data/usersData.js";


const idModal = 'form-service-modal';
const idTable = 'serviceTable';
const btnSubmit = document.getElementById('btn-submit-modal');
const columns = ['service_number', 'plan_name', 'client_name', 'status', 'start_date', 'end_date'];
const specialOptions = {status: 'status'};
const titleModal = document.getElementById('title-modal');

document.addEventListener('DOMContentLoaded', async function() {
    statusListener();
    tagElement();

    const plansData = await getPlans();

    console.log(plansData);

    insertDataInOptionsArray(serviceFieldsModal.plan_id, plansData, 'plan');
    insertDataInOptions(serviceFieldsModal.status, {Activo: 'Activo', Suspendido: 'Suspendido', Terminado: 'Terminado'});
});






document.getElementById('serviceTable').addEventListener('click', function (e) {
    const btn = e.target.closest('.action-btn');
    const id = btn.getAttribute('data-id');
    const action = btn.getAttribute('data-action');

    if (!btn) return;

    switch (action)
    {
        case 'edit':
            showEditServiceModal(id);
            break;
        case 'delete':
            deleteServiceAction(id);
            break;
    }



});



async function showCreateServiceModal() {

    clearModal(serviceFieldsModal);

    serviceFieldsModal.client_id.disabled = false;
    serviceFieldsModal.status.disabled = true;

    const clientsData = await getClientsWithOutService();
    insertDataInOptionsArray(serviceFieldsModal.client_id, clientsData, 'cliente');

    serviceFieldsModal.plan_id.value = 'none';
    serviceFieldsModal.status.value = 'Activo';

    btnSubmit.onclick = addService;
    showModal(idModal);
}

window.showCreateServiceModal = showCreateServiceModal;




async function deleteServiceAction(id)
{
    const userResponse = await confirmAction({title: '¿Quieres eliminar este servicio?', text: 'No lo podras recuperar', action: 'Eliminar', icon: 'warning'});

    if (!userResponse.isConfirmed) {
        return;
    }

    const response = await deleteService(id);

    if (response.error) {
        errorAlert({title: 'Error', text: response.message});
        throw new Error('Error al eliminar el usuario');
    }

    successAlert({title: 'Eliminado', text: response.message});
    deleteRow('row-serviceTable-' + id);
}



async function showEditServiceModal(id) {

    const clientsData = await getClientsWithOutService();
    insertDataInOptionsArray(serviceFieldsModal.client_id, clientsData, 'cliente');

    const response = await getService(id);

    if (response.service.status === 'Terminado') {
        showValidationErrors({errors: ['Este servicio ha sido marcado como terminado. No se puede modificar']});
        throw new Error('Este servicio ha sido terminado. No se puede modificar');
    }

    // Insertar datos
    serviceFieldsModal.status.disabled = false;
    const select = serviceFieldsModal.client_id;
    const option = document.createElement('option');
    option.value = response.service.client_id;
    option.innerText = response.service.client_name;
    select.appendChild(option);
    select.disabled = true;


    for (let key in serviceFieldsModal) {
        serviceFieldsModal[key].value = response.service[key];
    }


    btnSubmit.textContent = 'Modificar servicio';
    btnSubmit.onclick = editService;
    titleModal.textContent = 'Modificar servicio';
    showModal(idModal);
}






// Funciones fetch

async function addService() {
    const serviceData = getValuesModal(serviceFieldsModal);
    const response = await createService(serviceData, csrfToken);

    if (response.errors) {
        showValidationErrors(response.errors);
        return;
    }

    successAlert({title: 'Servicio agregado', text: response.message});
    addRow(response.service, idTable, columns, specialOptions);
    hideModal(idModal);
}


async function editService() {

    const serviceData = getValuesModal(serviceFieldsModal);

    if (serviceData.status === 'Terminado') {
        const userResponse = await confirmAction({
            title: '¿Estas seguro?',
            text: 'Una vez que lo marques como terminado no podras cambiarlo despues',
            action: 'Confirmar',
            icon: 'warning'
        });

        if (!userResponse.isConfirmed) {
            return;
        }
    }

    const response = await updateService(serviceData, serviceData.id);

    if (response.errors) {
        showValidationErrors(response.errors);
        return;
    }

    if (response.error) {
        errorAlert({title: 'Error', text: response.message});
        return;
    }

    successAlert({title: 'Actualizado', text: response.message});
    updateRow(response.service, 'row-serviceTable-' + serviceData.id, columns, specialOptions);
    hideModal(idModal);
}
