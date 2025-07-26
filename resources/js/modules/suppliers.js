import { showModal, hideModal } from '../components/modals.js';
import { insertDataInOptions } from '../utils/insertDataInOptions.js';
import { supplierFieldsModal } from '../data/suppliersData.js';
import { phonePrefixes } from '../utils/phonePrefixes.js';
import { showValidationErrors } from "../utils/showValidationErrors.js";
import { addRow, deleteRow, updateRow } from "../utils/rows.js";
import { customAlert, confirmAction } from "../components/alert.js";
import { createSupplier, deleteSupplier, getSupplier, updateSupplier } from "../api/suppliers.js";
import { phoneListener } from "../utils/Listeners.js";


$(document).ready(function () {
    $('#supplierTable').DataTable({
        lengthChange: false,
        pageLength: 10,
        info: false,
        language: {
            search: "",
            searchPlaceholder: "Buscar",
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-MX.json'
        }
    });
});



document.addEventListener('DOMContentLoaded', () => {
    console.log('Suppliers page loaded');
    phoneListener();
});



document.getElementById('supplierTable').addEventListener('click', function (e) {
    const btn = e.target.closest('.action-btn');
    if (!btn) return;

    const id = btn.getAttribute('data-id');
    if (!id) return;

    if (btn.classList.contains('delete-button')) {
        deleteSupplierAction(id);
    } else if (btn.classList.contains('edit-button')) {
        showEditSupplierModal(id);
    }
});




async function deleteSupplierAction(userId) {

    const userResponse = await confirmAction({
        title: 'Eliminar provedor',
        text: 'No podras recuperarlo y todos los productos asociados a este se marcaran como "Sin proveedor"',
        icon: 'warning',
        action: 'Eliminar'
    });

    if (!userResponse.isConfirmed) {
        return;
    }

    const response = await deleteSupplier(userId);

    if (response.error) {
        customAlert({title: 'Error', text: response.message, icon: 'error'});
        return;
    }

    customAlert({title: 'Eliminado', text: response.message, icon: 'success'});

    const idRow = `row-supplierTable-${userId}`;
    deleteRow(idRow);
    return;
}




export function showCreateSupplierModal() {

    const button = document.getElementById('btn-submit-modal');

    for (let key in supplierFieldsModal) {
        if (!(supplierFieldsModal[key] instanceof HTMLSelectElement)) {
            supplierFieldsModal[key].value = '';
        }
    }

    insertDataInOptions(supplierFieldsModal.prefix, phonePrefixes);

    document.getElementById('title-modal').innerText = "Agregar nuevo provedor";
    document.getElementById('btn-submit-modal').innerText = "Agregar";
    button.onclick = addSupplier;

    showModal('form-supplier-modal');
}

window.showCreateSupplierModal = showCreateSupplierModal;




async function addSupplier() {

    const supplierData = {
        name: supplierFieldsModal.name.value,
        email: supplierFieldsModal.email.value,
        phone: supplierFieldsModal.phone.value,
        address: supplierFieldsModal.address.value,
        country: supplierFieldsModal.country.value,
        state: supplierFieldsModal.state.value,
        city: supplierFieldsModal.city.value,
        prefix: supplierFieldsModal.prefix.value
    };

    const response = await createSupplier(supplierData, csrfToken);

    if (response.errors) {
        showValidationErrors(response.errors);
        throw new Error('Errores de validacion');
    }

    if (response.error) {
        customAlert({ title: 'Error', text: response.message, icon: 'error' });
    }

    customAlert({ title: 'Éxito', text: response.message, icon: 'success' });

    const data = response.supplier;
    const idTable = 'supplierTable';
    const columns = ['name', 'email', 'prefix', 'phone', 'country', 'state', 'city', 'address'];
    const specialOptions = {phone: 'phone'};


    addRow(data, idTable, columns, specialOptions);
    hideModal('form-supplier-modal');
}






export async function showEditSupplierModal(id) {

    const button = document.getElementById('btn-submit-modal')
    const data = await getSupplier(id);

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

    showModal('form-supplier-modal');

}



async function updateSupplierAction() {

    const supplierData = {
        name: supplierFieldsModal.name.value,
        email: supplierFieldsModal.email.value,
        phone: supplierFieldsModal.phone.value,
        address: supplierFieldsModal.address.value,
        country: supplierFieldsModal.country.value,
        state: supplierFieldsModal.state.value,
        city: supplierFieldsModal.city.value,
        prefix: supplierFieldsModal.prefix.value,
        id: supplierFieldsModal.id.value,

    };

    const response = await updateSupplier(supplierData, supplierData.id);

    if (response.errors) {

        if (typeof(response.errors) === 'string') {
            customAlert({title: 'Error', text: response.errors, icon: 'error'});
        }

        showValidationErrors(response.errors);
        throw new Error('Error de validacion al modificar datos de un proveedor');
    }

    if (response.error) {
        customAlert({ title: 'Error', text: response.message, icon: 'error' });
        throw new Error(response.message);
    }

    customAlert({ title: 'Actualizado', text: response.message, icon: 'success' });


    const data = response.supplier;
    const idRow = `row-supplierTable-${data.id}`;
    const columns = ['name', 'email', 'prefix', 'phone', 'country', 'state', 'city', 'address'];
    const specialOptions = { status: 'status', phone: 'phone' };


    updateRow(data, idRow, columns, specialOptions);
    hideModal('form-supplier-modal');
}
