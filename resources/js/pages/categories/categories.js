import { deleteCategory, createCategory, getCategory, updateCategory } from '../../api/categories';
import { showValidationErrors } from '../../utils/showValidationErrors';
import { customAlert, confirmAction } from "../../components/alert";
import { showModal, hideModal } from "../../components/modals";
import { deleteRow, addRow, updateRow } from "../../utils/rows";
// import { inserDataInOptions } from "../../utils/insertDataInOptions";

import { categoryFieldsModal } from './data';


document.addEventListener('click', function (e) {
    const btn = e.target.closest('.action-btn');
    if (!btn) return;

    if (btn.classList.contains('delete-button')) {
        deleteCategoryAction(btn.getAttribute('data-id'));
    }

    else if (btn.classList.contains('view-button')) {
        viewCategoryAction(btn.getAttribute('data-id'));
    }

    else if (btn.classList.contains('edit-button')) {
        showEditCategoryModal(btn.getAttribute('data-id'));
    }
});






function showCreateCategoryModal() {

    for (const field in categoryFieldsModal) {
        if (categoryFieldsModal[field] instanceof HTMLElement) {
            categoryFieldsModal[field].value = '';
        }
    }

    const button = document.getElementById('btn-submit-modal');

    button.onclick = addCategory;
    showModal('formCategoryModal');
}

window.showCreateCategoryModal = showCreateCategoryModal;



async function addCategory() {

    const categoryData = {
        name: categoryFieldsModal.name.value,
        description: categoryFieldsModal.description.value
    };

    console.table(categoryData);
    const response = await createCategory(categoryData, csrfToken);

    if (response.errors) {
        showValidationErrors(response.errors);
        return;
    }

    console.log(response);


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

    addRow(response.category, 'categoryTable', ['name', 'description'], {});
    hideModal('formCategoryModal');

}






async function showEditCategoryModal(id) {

    const button = document.getElementById('btn-submit-modal');
    const title = document.getElementById('title-modal');

    const response = await getCategory(id);
 
    for (const field in categoryFieldsModal) {
        if (categoryFieldsModal[field] instanceof HTMLElement) {
            categoryFieldsModal[field].value = response.category[field];
        }
    }

    title.textContent = 'Editar categoria';
    button.textContent = 'Actualizar categoria';
    button.onclick = editCategory;
    showModal('formCategoryModal');
}



async function editCategory() {
    
    
    const categoryData = {
        name: categoryFieldsModal.name.value,
        description: categoryFieldsModal.description.value,
        id: categoryFieldsModal.id.value
    };

    const response = await updateCategory(categoryData, categoryData.id);


    if (response.errors) {
        showValidationErrors(response.errors);
        return;
    }

    if (response.error) {
        customAlert({
            title: 'Error al actualizar',
            text: response.message,
            icon: 'error'
        });
        throw new Error(response.message);
    }

    customAlert({
        title: 'Categoría actualizada',
        text: response.message,
        icon: 'success'
    });


    updateRow(response.category, 'categoryTable', ['name', 'description'], {});
    hideModal('formCategoryModal');
    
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

    const result = await deleteCategory(id);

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
    





