import {createResource, deleteResource, updateResource, getResource} from "../api/apiFetch.js";
import { showValidationErrors } from '../utils/showValidationErrors';
import { customAlert, confirmAction, errorAlert } from "../components/alert";
import { showModal, hideModal } from "../components/modals";
import { deleteRow, addRow, updateRow } from "../utils/rows";
import { categoryFieldsModal } from '../data/categoriesData';


const module = 'categories';

const title = document.getElementById('title-modal');
const button = document.getElementById('btn-submit-modal');
const closeModalBtn = document.getElementById('btn-close-modal');

if (closeModalBtn)
{
    closeModalBtn.addEventListener('click', function () {
        hideModal('form-category-modal');
    });
}






document.getElementById('categoryTable').addEventListener('click', function (e) {
    const btn = e.target.closest('.action-btn');
    if (!btn) return;

    const id = btn.getAttribute('data-id');
    const action = btn.getAttribute('data-action');

    switch (action)
    {
        case 'edit':
            showEditCategoryModal(id);
            break;
        case 'delete':
            deleteCategoryAction(id);
            break;
    }
});



function showCreateCategoryModal() {

    for (const field in categoryFieldsModal) {
        if (categoryFieldsModal[field] instanceof HTMLElement) {
            categoryFieldsModal[field].value = '';
        }
    }

    title.textContent = 'Registrar nueva categoria';
    button.onclick = addCategory;
    button.textContent = 'Registrar categoria'
    showModal('form-category-modal');
}

window.showCreateCategoryModal = showCreateCategoryModal;



async function addCategory() {

    const categoryData = {
        name: categoryFieldsModal.name.value,
        description: categoryFieldsModal.description.value
    };

    const response = await createResource(categoryData, module, csrfToken);

    if (response.errors) {
        showValidationErrors(response.errors);
        return;
    }


    if (response.error) {
        customAlert({
            title: 'Error al crear',
            text: response.message,
            icon: 'error'
        });
        throw new Error(response.message);
    }

    customAlert({
        title: 'Categoría creada',
        text: response.message,
        icon: 'success'
    });

    addRow(response.category, 'categoryTable', ['name', 'description'], {}, 'categories');
    hideModal('form-category-modal');

}






async function showEditCategoryModal(id) {


    const response = await getResource(id, module);

    for (const field in categoryFieldsModal) {
        if (categoryFieldsModal[field] instanceof HTMLElement) {
            categoryFieldsModal[field].value = response.category[field];
        }
    }

    title.textContent = 'Editar categoria';
    button.textContent = 'Actualizar categoria';
    button.onclick = editCategory;
    showModal('form-category-modal');
}



async function editCategory() {


    const categoryData = {
        name: categoryFieldsModal.name.value,
        description: categoryFieldsModal.description.value,
        id: categoryFieldsModal.id.value
    };

    const response = await updateResource(categoryData, categoryData.id, module);


    if (response.errors) {

        if (typeof(response.errors) === 'string') {
            customAlert({title: 'Error', text: response.errors, icon: 'error'});
        }

        showValidationErrors(response.errors);
        throw new Error('Error de validacion al modificar datos de una categoria');
    }

    if (response.error) {
        customAlert({ title: 'Error', text: response.message, icon: 'error' });
        throw new Error(response.message);
    }

    customAlert({ title: 'Categoria', text: response.message, icon: 'success' });


    updateRow(response.category, 'row-categoryTable-' + categoryData.id, ['name', 'description'], {});
    hideModal('form-category-modal');

}





async function deleteCategoryAction(id) {

    const response = await confirmAction({
        title: 'Eliminar categoria',
        text: '¿Estás seguro de que quieres eliminar esta categoría?',
        icon: 'warning',
        action: 'Eliminar'
    });

    if (!response.isConfirmed) {
        return;
    }

    const result = await deleteResource(id, module);

    if (result.errors) {

        if (Object.keys(result.errors).length === 1) {
            errorAlert({title: 'Error', text: result.message});
            return;
        }

        showValidationErrors(result.errors);
        return;
    }


    if (result.error) {

        customAlert({
            title: 'Error al eliminar',
            text: result.message,
            icon: 'error'
        });

        throw new Error(result.message);
    }


    customAlert({
        title: 'Categoría eliminada',
        text: result.message,
        icon: 'success'
    });

    const idRow = `row-categoryTable-${id}`;

    deleteRow(idRow);
}






