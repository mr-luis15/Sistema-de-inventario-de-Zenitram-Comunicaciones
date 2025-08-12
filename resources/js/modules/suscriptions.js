import {statusListener, tagElement} from "../utils/Listeners.js";
import {clearModal, showModal, getValuesModal, hideModal, areAllFieldsFilled} from "../components/modals.js";
import {suscriptionFieldsModal} from "../data/suscriptionData.js";
import {insertDataInOptions, insertDataInOptionsArray} from "../utils/insertDataInOptions.js";
import {confirmAction, errorAlert, successAlert} from "../components/alert.js";
import {addRow, deleteRow, updateRow} from "../utils/rows.js";
import {showValidationErrors} from "../utils/showValidationErrors.js";
import {createResource, updateResource, deleteResource, getResource, getList} from "../api/apiFetch.js";



const module = 'suscriptions';
const idModal = 'form-suscription-modal';
const idTable = 'suscriptionTable';
const btnSubmit = document.getElementById('btn-submit-modal');
const columns = ['suscription_number', 'plan_name', 'client_name', 'status', 'start_date', 'end_date'];
const specialOptions = {status: 'status'};
const titleModal = document.getElementById('title-modal');


const closeModalBtn = document.getElementById('btn-close-modal');

closeModalBtn.addEventListener('click', function () {
   hideModal('form-suscription-modal');
});


document.addEventListener('DOMContentLoaded', async function()
{
    statusListener();
    tagElement();

    const plansData = await getList('plans');
    const statusSuscription = {
        Activo: 'Activo',
        Suspendido: 'Suspendido',
        Terminado: 'Terminado'
    }


    insertDataInOptionsArray(suscriptionFieldsModal.plan_id, plansData.data, 'plan');
    insertDataInOptions(suscriptionFieldsModal.status, statusSuscription, 'estatus');
});






document.getElementById(idTable).addEventListener('click', function (e) {
    const btn = e.target.closest('.action-btn');
    const id = btn.getAttribute('data-id');
    const action = btn.getAttribute('data-action');

    if (!btn) return;

    switch (action)
    {
        case 'edit':
            showEditSuscriptionModal(id);
            break;
        case 'delete':
            deleteSuscriptionAction(id);
            break;
    }



});



async function showCreateSuscriptionModal()
{
    clearModal(suscriptionFieldsModal);

    suscriptionFieldsModal.client_id.disabled = false;
    suscriptionFieldsModal.status.disabled = true;

    const clientsData = await getList('users/clients/noService');

    insertDataInOptionsArray(suscriptionFieldsModal.client_id, clientsData.data, 'cliente');

    suscriptionFieldsModal.plan_id.value = 'none';
    suscriptionFieldsModal.status.value = 'Activo';

    btnSubmit.onclick = addService;
    btnSubmit.textContent = 'Registrar Suscripción';
    titleModal.textContent = 'Registrar Suscripción';
    showModal(idModal);
}

window.showCreateSuscriptionModal = showCreateSuscriptionModal;




async function deleteSuscriptionAction(id)
{
    const userResponse = await confirmAction({
        title: '¿Quieres eliminar esta suscripción?',
        text: 'No lo podras recuperar',
        action: 'Eliminar',
        icon: 'warning'
    });

    if (!userResponse.isConfirmed) {
        return;
    }

    const response = await deleteResource(id, module);

    if (response.status === 404)
    {
        errorAlert({title: 'Error', text: 'No se ha encontrado la suscripción'});
        return;
    }

    if (response.errors)
    {
        if (Object.keys(response.errors).length === 1)
        {
            errorAlert({title: 'Error', text: response.errors.suscription[0]});
            return;
        }

        showValidationErrors(response.errors);
        return;
    }


    if (response.error) {
        errorAlert({title: 'Error', text: response.message});
        throw new Error('Error al eliminar el usuario');
    }

    successAlert({title: 'Eliminado', text: response.message});
    deleteRow('row-suscriptionTable-' + id);
}



async function showEditSuscriptionModal(id)
{
    const response = await getResource(id, module);

    if (response.suscription.status === 'Terminado') {
        showValidationErrors({errors: ['Esta suscripción ha sido marcada como terminada. No se puede modificar']});
        return;
    }


    const select = suscriptionFieldsModal.client_id;
    const option = document.createElement('option');
    suscriptionFieldsModal.status.disabled = false;
    select.disabled = true;


    option.value = response.suscription.client_id;
    option.innerText = response.suscription.client_name;
    select.appendChild(option);


    for (let key in suscriptionFieldsModal) {
        suscriptionFieldsModal[key].value = response.suscription[key];
    }


    btnSubmit.textContent = 'Modificar servicio';
    btnSubmit.onclick = editService;
    titleModal.textContent = 'Modificar servicio';
    showModal(idModal);
}






// Funciones fetch

async function addService()
{
    const serviceData = getValuesModal(suscriptionFieldsModal);
    serviceData.suscription_number = '#';


    if (areAllFieldsFilled(serviceData)) {
        return;
    }


    const response = await createResource(serviceData, module, csrfToken);


    if (response.errors) {
        showValidationErrors(response.errors);
        return;
    }

    successAlert({title: 'Servicio agregado', text: response.message});
    addRow(response.service, idTable, columns, specialOptions);
    hideModal(idModal);
}





async function editService() {

    const serviceData = getValuesModal(suscriptionFieldsModal);
    serviceData.suscription_number = '#';


    if (areAllFieldsFilled(serviceData)) {
        return;
    }


    if (serviceData.status === 'Terminado') {
        const userResponse = await confirmAction({
            title: '¿Estas seguro?',
            text: 'Una vez que lo marques como terminado no podras cambiarlo después',
            action: 'Confirmar',
            icon: 'warning'
        });

        if (!userResponse.isConfirmed) {
            return;
        }
    }

    const response = await updateResource(serviceData, serviceData.id, module);

    if (response.errors) {
        showValidationErrors(response.errors);
        return;
    }

    if (response.error) {
        errorAlert({title: 'Error', text: response.message});
        return;
    }

    successAlert({title: 'Actualizado', text: response.message});
    updateRow(response.suscription, 'row-suscriptionTable-' + serviceData.id, columns, specialOptions);
    hideModal(idModal);
}
