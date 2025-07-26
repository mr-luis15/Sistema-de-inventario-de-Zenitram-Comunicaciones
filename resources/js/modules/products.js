import { statusListener, tagElement } from "../utils/Listeners";
import { deleteProduct, createProduct, updateProduct, getProduct } from "../api/products";;

import { getCategoryList } from "../api/categories";
import { getSupplierList } from "../api/suppliers";

import { customAlert, confirmAction, successAlert, errorAlert } from "../components/alert";
import { addRow, deleteRow, updateRow } from "../utils/rows";
import { insertDataInOptionsArray } from "../utils/insertDataInOptions";
import { hideModal, showModal, clearModal } from "../components/modals";
import { productFieldsModal } from "../data/productsData";
import { showValidationErrors } from "../utils/showValidationErrors";


$(document).ready(function () {
    $('#productTable').DataTable({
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



document.addEventListener('DOMContentLoaded', async function () {
    statusListener();
    tagElement();


    const categoryData = await getCategoryList();
    const supplierData = await getSupplierList();

    insertDataInOptionsArray(productFieldsModal['category'], categoryData.categories, 'categoria');
    insertDataInOptionsArray(productFieldsModal['supplier'], supplierData.suppliers, 'proveedor');

});




document.getElementById('productTable').addEventListener('click', function (e) {
    const btn = e.target.closest('.action-btn');
    if (!btn) return;

    const id = btn.getAttribute('data-id');
    if (!id) return;

    if (btn.classList.contains('delete-button')) {
        deleteProductAction(id);

    } else if (btn.classList.contains('edit-button')) {
        showEditProductModal(id);
    }
});



async function showCreateProductModal() {
    
    clearModal(productFieldsModal);

    const button = document.getElementById('btn-submit-modal');
    const title = document.getElementById('title-modal');

    button.textContent = 'Registrar nuevo producto';
    title.textContent = 'Registrar Producto';



    productFieldsModal.category.value = 'none';
    productFieldsModal.supplier.value = 'none';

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
        console.log(key + " " + response[key]);
    }

    button.onclick = editProduct;
    showModal('form-product-modal');
}










// Funciones que manekan las respuestas de los productos

async function addProduct() {

    const productData = {
        name: productFieldsModal.name.value,
        description: productFieldsModal.description.value,
        price: productFieldsModal.price.value,
        stock: productFieldsModal.stock.value,
        supplier_id: productFieldsModal.supplier.value,
        category_id: productFieldsModal.category.value
    };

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

    const productData = {
        id: productFieldsModal.id.value,
        name: productFieldsModal.name.value,
        description: productFieldsModal.description.value,
        price: productFieldsModal.price.value,
        stock: productFieldsModal.stock.value,
        supplier: productFieldsModal.supplier.value,
        category: productFieldsModal.category.value
    };

    const response = await updateProduct(productData, productData.id);

    if (response.errors) {
        showValidationErrors(response.errors);
        throw new Error('Error de validación de datos');
    }

    successAlert({title: 'Actualizado', text: response.message});
    updateRow(response.product, 'row-productTable-' + productData.id, ['name', 'description', 'price', 'stock', 'category', 'supplier'], {price: 'price'});
    hideModal('form-product-modal');
}


