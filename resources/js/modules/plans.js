import { statusListener, tagElement } from "../utils/Listeners";
import {showModal, hideModal, clearModal, getValuesModal, areAllFieldsFilled} from "../components/modals";
import { confirmAction, successAlert, errorAlert } from "../components/alert";
import { deleteRow, addRow, updateRow } from "../utils/rows";
import { planFieldsModal } from "../data/planData";
import { showValidationErrors } from "../utils/showValidationErrors";
import {createResource, updateResource, deleteResource, getResource} from "../api/apiFetch.js";

const module = 'plans';
const closeModal = document.getElementById('btn-close-modal');

closeModal.addEventListener('click', function () {
   hideModal('form-plan-modal');
});



document.addEventListener('DOMContentLoaded', async function () {
    statusListener();
    tagElement();
});




document.getElementById('planTable').addEventListener('click', function (e) {
    const btn = e.target.closest('.action-btn');
    if (!btn) return;

    const id = btn.getAttribute('data-id');
    const action = btn.getAttribute('data-action');

    switch (action)
    {
        case 'edit':
            showEditPlanModal(id);
            break;
        case 'delete':
            deletePlanAction(id);
            break;
    }
});




function showCreatePlanModal()
{
    const button = document.getElementById('btn-submit-modal');
    const title = document.getElementById('title-modal');

    title.textContent = 'Agregar nuevo plan';
    button.textContent = 'Agregar plan';

    clearModal(planFieldsModal);
    button.onclick = addPlan;
    showModal('form-plan-modal');
}

window.showCreatePlanModal = showCreatePlanModal;


async function deletePlanAction(id) {

    const userResponse = await confirmAction({
        title: '¿Quieres eliminar este plan?',
        text: 'El plan será eliminado',
        icon: 'warning',
        action: 'Eliminar'
    });

    if (!userResponse.isConfirmed) {
        return;
    }

    const response = await deleteResource(id, module);

    if (response.error) {
        errorAlert({title: 'Error', text: response.message});
        throw new Error('Error: hubo un error al eliminar el usuario');
    }

    deleteRow('row-planTable-' + id);
    successAlert({title: 'Eliminado', text: response.message});
}



async function showEditPlanModal(id) {

    const title = document.getElementById('title-modal');
    const button = document.getElementById('btn-submit-modal');

    title.textContent = 'Actualizar Plan';
    button.textContent = 'Actualizar plan';
    button.onclick = editPlan;

    const response = await getResource(id, module);

    for (let key in planFieldsModal) {
        planFieldsModal[key].value = response[key];
    }

    button.onclick = editPlan;
    showModal('form-plan-modal');

}



// Funciones de fetch


async function addPlan() {

    const planData = getValuesModal(planFieldsModal)


    if (areAllFieldsFilled(planData)) {
        return;
    }


    const response = await createResource(planData, module, csrfToken);

    if (response.errors) {
        showValidationErrors(response.errors);
        throw new Error('Error de valicacion: error al crear el plan');
    }

    if (response.error) {
        errorAlert({title: 'Error', text: response.message});
        throw new Error('Error: error al crear el plan');
    }

    successAlert({title: 'Registrado', text: response.message});
    addRow(response.plan, 'planTable', ['name', 'description', 'price', 'speed', 'folio'], {price: 'price', speed: 'speed'}, 'plans');
    hideModal('form-plan-modal');
}



async function editPlan() {

    const planData = getValuesModal(planFieldsModal);

    if (areAllFieldsFilled(planData)) {
        return;
    }

    const response = await updateResource(planData, planData.id, module);


    if (response.errors) {
        showValidationErrors(response.errors);
        throw new Error('Error de validacion: error al actualizar usuario');
    }

    if (response.error) {
        errorAlert({title: 'Error', text: response.message});
        throw new Error('Error al actualizar usuario');
    }

    successAlert({title: 'Actualizado', text: response.message});
    updateRow(response.plan, 'row-planTable-' + planData.id, ['name', 'description', 'price', 'speed', 'folio'], {price: 'price', speed: 'speed'});
    hideModal('form-plan-modal');
}


