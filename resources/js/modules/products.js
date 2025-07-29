import { statusListener, tagElement } from "../utils/Listeners";
import { deleteProduct, createProduct, updateProduct, getProduct } from "../api/products";;

import { getCategoryList } from "../api/categories";
import { getSupplierList } from "../api/suppliers";

import { customAlert, confirmAction, successAlert, errorAlert } from "../components/alert";
import { addRow, deleteRow, updateRow } from "../utils/rows";
import { insertDataInOptionsArray } from "../utils/insertDataInOptions";
import {hideModal, showModal, clearModal, getValuesModal} from "../components/modals";
import { productFieldsModal } from "../data/productsData";
import { showValidationErrors } from "../utils/showValidationErrors";

document.addEventListener('DOMContentLoaded', async function () {
    statusListener();
    tagElement();

    const categoryData = await getCategoryList();
    const supplierData = await getSupplierList();

    console.log(categoryData);

    insertDataInOptionsArray(productFieldsModal.category_id, categoryData, 'categoria');
    insertDataInOptionsArray(productFieldsModal.supplier_id, supplierData, 'proveedor');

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

    const response = await getProduct(id);

    for (let key in productFieldsModal) {
        productFieldsModal[key].value = response[key] ?? 'none';
    }

    button.onclick = editProduct;
    showModal('form-product-modal');
}










// Funciones fetch

async function addProduct() {

    const productData = getValuesModal(productFieldsModal);
    const response = await createProduct(productData, csrfToken);

    if (response.errors) {
        showValidationErrors(response.errors);
        throw new Error('Validation errors occurred');
    }

    if (response.error) {
        customAlert({ title: 'Error al crear producto', text: response.message, icon: 'error' });
        return;
    }

    customAlert({ title: 'Producto creado', text: response.message, icon: 'success' });

    addRow(response.product, 'productTable', ['name', 'description', 'price', 'stock', 'category', 'supplier'], { price: 'price' });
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

    const response = await deleteProduct(id);

    if (response.error) {
        customAlert({ title: 'Error al eliminar', text: response.message, icon: 'error' });
        return;
    }

    customAlert({ title: 'Producto eliminado', text: response.message, icon: 'success' });
    deleteRow('row-productTable-' + id);
}



async function editProduct() {

    const productData = getValuesModal(productFieldsModal);
    const response = await updateProduct(productData, productData.id);

    if (response.errors) {
        showValidationErrors(response.errors);
        throw new Error('Error de validación de datos');
    }

    successAlert({title: 'Actualizado', text: response.message});
    updateRow(response.product, 'row-productTable-' + productData.id, ['name', 'description', 'price', 'stock', 'category', 'supplier'], {price: 'price'});
    hideModal('form-product-modal');
}


