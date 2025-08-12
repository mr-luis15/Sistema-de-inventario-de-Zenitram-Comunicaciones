import {showModal, hideModal, getValuesModal, areAllFieldsFilled} from '../components/modals.js';
import { insertDataInOptions } from '../utils/insertDataInOptions.js';
import { supplierFieldsModal } from '../data/suppliersData.js';
import { phonePrefixes } from '../utils/phonePrefixes.js';
import { showValidationErrors } from "../utils/showValidationErrors.js";
import { addRow, deleteRow, updateRow } from "../utils/rows.js";
import { customAlert, confirmAction } from "../components/alert.js";
import { phoneListener } from "../utils/Listeners.js";
import { getResource, updateResource, createResource, deleteResource } from "../api/apiFetch.js";


const module = 'suppliers';
const columns = ['name', 'email', 'prefix', 'phone', 'country', 'state', 'city', 'address'];
const specialOptions = { status: 'status', phone: 'phone' };
const idModal = 'form-supplier-modal';
const idTable = 'supplierTable';


const closeModalBtn = document.getElementById('btn-close-modal');

if (closeModalBtn)
{
    closeModalBtn.addEventListener('click', function () {
       hideModal('form-supplier-modal');
    });
}






document.addEventListener('DOMContentLoaded', () => {
    phoneListener();
});



document.getElementById('supplierTable').addEventListener('click', function (e) {
    const btn = e.target.closest('.action-btn');
    if (!btn) return;

    const id = btn.getAttribute('data-id');
    const action = btn.getAttribute('data-action');

    switch (action)
    {
        case 'edit':
            showEditSupplierModal(id);
            break;
        case 'delete':
            deleteSupplierAction(id);
            break;
    }
});




async function deleteSupplierAction(id) {

    const userResponse = await confirmAction({
        title: 'Eliminar provedor',
        text: 'No podras recuperarlo y todos los productos asociados a este se marcaran como "Sin proveedor"',
        icon: 'warning',
        action: 'Eliminar'
    });

    if (!userResponse.isConfirmed) {
        return;
    }

    const response = await deleteResource(id, module);

    if (response.errors) {

        if (Object.keys(response.errors).length == 1) {
            customAlert({title: 'Error', text: response.message, icon: 'error'});
            return;
        }

        showValidationErrors(response.errors);
        return;
    }

    if (response.error) {
        customAlert({title: 'Error', text: response.message, icon: 'error'});
        return;
    }

    customAlert({title: 'Eliminado', text: response.message, icon: 'success'});

    const idRow = `row-supplierTable-${id}`;
    deleteRow(idRow);
}




export function showCreateSupplierModal() {

    const button = document.getElementById('btn-submit-modal');

    for (let key in supplierFieldsModal) {
        if (!(supplierFieldsModal[key] instanceof HTMLSelectElement)) {
            supplierFieldsModal[key].value = '';
        }
    }

    insertDataInOptions(supplierFieldsModal.prefix, phonePrefixes, 'prefijo');

    document.getElementById('title-modal').innerText = "Agregar nuevo provedor";
    document.getElementById('btn-submit-modal').innerText = "Registrar proveedor";
    button.onclick = addSupplier;

    showModal(idModal);
}

window.showCreateSupplierModal = showCreateSupplierModal;




async function addSupplier() {

    const supplierData = getValuesModal(supplierFieldsModal);


    if (areAllFieldsFilled(supplierData)) {
        return;
    }


    const response = await createResource(supplierData, module, csrfToken);

    if (response.errors) {
        showValidationErrors(response.errors);
        throw new Error('Errores de validacion');
    }

    if (response.error) {
        customAlert({ title: 'Error', text: response.message, icon: 'error' });
    }

    customAlert({ title: 'Éxito', text: response.message, icon: 'success' });

    console.log(response);

    addRow(response.supplier, idTable, columns, specialOptions, 'suppliers');
    hideModal(idModal);
}






export async function showEditSupplierModal(id) {

    const button = document.getElementById('btn-submit-modal')
    const data = await getResource(id, module);

    for (let key in supplierFieldsModal) {
        if (!(supplierFieldsModal[key] instanceof HTMLSelectElement)) {
            supplierFieldsModal[key].value = data.supplier[key];
        } else {
            switch (supplierFieldsModal[key].id) {
                case 'prefix-modal':
                    insertDataInOptions(supplierFieldsModal[key], phonePrefixes);
                    supplierFieldsModal[key].value = data.supplier.prefix;
                    break;
                default:
                    supplierFieldsModal[key].value = data.supplier[key];
            }
        }
    }

    document.getElementById('title-modal').innerText = "Actualizar datos";
    document.getElementById('btn-submit-modal').innerText = "Actualizar datos";
    button.onclick = updateSupplierAction;

    showModal(idModal);
}



async function updateSupplierAction() {

    const supplierData = getValuesModal(supplierFieldsModal);

    if (areAllFieldsFilled(supplierData)) {
        return;
    }

    const response = await updateResource(supplierData, supplierData.id, module);

    if (response.errors) {

        if (typeof(response.errors) === 'string') {
            customAlert({title: 'Error', text: response.errors, icon: 'error'});
        }

        showValidationErrors(response.errors);
        return;
    }

    if (response.error) {
        customAlert({ title: 'Error', text: response.message, icon: 'error' });
        throw new Error(response.message);
    }

    customAlert({ title: 'Actualizado', text: response.message, icon: 'success' });

    const idRow = `row-supplierTable-${response.supplier.id}`;

    updateRow(response.supplier, idRow, columns, specialOptions);
    hideModal(idModal);
}
