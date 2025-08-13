import {getList, createResource, deleteResource, updateResource, getResource} from "../api/apiFetch.js";
import { statusListener, tagElement } from "../utils/Listeners";
import { customAlert, confirmAction, successAlert, errorAlert } from "../components/alert";
import { addRow, deleteRow, updateRow } from "../utils/rows";
import { insertDataInOptionsArray } from "../utils/insertDataInOptions";
import {hideModal, showModal, clearModal, getValuesModal, areAllFieldsFilled} from "../components/modals";
import { productFieldsModal } from "../data/productsData";
import { showValidationErrors } from "../utils/showValidationErrors";


const idTable = 'productTable';
const columns = ['name', 'price', 'stock', 'category', 'supplier'];
const specialOptions = { price: 'price' };


const closeModalBtn = document.getElementById('btn-close-modal');

if (closeModalBtn)
{
    closeModalBtn.addEventListener('click', function () {
        hideModal('form-product-modal');
    });
}


document.addEventListener('DOMContentLoaded', async function () {
    statusListener();
    tagElement();

    const categoryData = await getList('categories');
    const supplierData = await getList('suppliers');

    insertDataInOptionsArray(productFieldsModal.category_id, categoryData.data, 'categoria');
    insertDataInOptionsArray(productFieldsModal.supplier_id, supplierData.data, 'proveedor');

});




document.getElementById('productTable').addEventListener('click', function (e) {
    const btn = e.target.closest('.action-btn');
    if (!btn) return;

    const id = btn.getAttribute('data-id');
    const action = btn.getAttribute('data-action');

    switch (action)
    {
        case 'edit':
            showEditProductModal(id);
            break;
        case 'delete':
            deleteProductAction(id);
            break;
    }

});



async function showCreateProductModal() {

    clearModal(productFieldsModal);

    const button = document.getElementById('btn-submit-modal');
    const title = document.getElementById('title-modal');

    button.textContent = 'Registrar nuevo producto';
    title.textContent = 'Registrar Producto';

    productFieldsModal.category_id.value = 'none';
    productFieldsModal.supplier_id.value = 'none';

    button.onclick = addProduct;
    showModal('form-product-modal');
}

window.showCreateProductModal = showCreateProductModal;




async function showEditProductModal(id) {

    clearModal(productFieldsModal);

    const button = document.getElementById('btn-submit-modal');
    const title = document.getElementById('title-modal');

    title.textContent = 'Actualizar Producto';
    button.textContent = 'Actualizar producto';

    const response = await getResource(id, 'products');

    for (let key in productFieldsModal) {
        productFieldsModal[key].value = response[key] ?? 'none';
    }

    button.onclick = editProduct;
    showModal('form-product-modal');
}










// Funciones fetch

async function addProduct() {

    const productData = getValuesModal(productFieldsModal);

    if (areAllFieldsFilled(productData)) {
        return;
    }

    const response = await createResource(productData, 'products', csrfToken);

    console.log(response);

    if (response.errors) {
        showValidationErrors(response.errors);
        throw new Error('Validation errors occurred');
    }

    if (response.error) {
        customAlert({ title: 'Error al crear producto', text: response.message, icon: 'error' });
        return;
    }

    customAlert({ title: 'Producto creado', text: response.message, icon: 'success' });

    addRow(response.product, idTable, columns, specialOptions, 'products');
    hideModal('form-product-modal');
}





async function deleteProductAction(id) {

    const userResponse = await confirmAction({
        title: '¿Eliminar producto?',
        text: '¿Estás seguro de que quieres eliminar este producto?',
        icon: 'warning',
        action: 'Eliminar'
    });

    if (!userResponse.isConfirmed) {
        return;
    }

    const response = await deleteResource(id, 'products');

    if (response.error) {
        customAlert({ title: 'Error al eliminar', text: response.message, icon: 'error' });
        return;
    }

    customAlert({ title: 'Producto eliminado', text: response.message, icon: 'success' });
    deleteRow('row-productTable-' + id);
}



async function editProduct() {

    const productData = getValuesModal(productFieldsModal);

    if (areAllFieldsFilled(productData)) {
        return;
    }

    const response = await updateResource(productData, productData.id, 'products');

    console.log(response);

    if (response.errors) {
        showValidationErrors(response.errors);
        throw new Error('Error de validación de datos');
    }

    const idRow = `row-${idTable}-${productData.id}`;

    successAlert({title: 'Actualizado', text: response.message});
    updateRow(response.product, idRow, columns, specialOptions);
    hideModal('form-product-modal');
}


