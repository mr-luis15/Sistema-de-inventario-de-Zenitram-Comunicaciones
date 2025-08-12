import { statusListener } from "../../utils/Listeners";
import { confirmAction, errorAlert, successAlert } from "../../components/alert";
import { deleteResource } from "../../api/apiFetch";
import { showValidationErrors } from "../../utils/showValidationErrors";
import { deleteRow } from "../../utils/rows";



document.addEventListener('DOMContentLoaded', function () {
    statusListener();
});


const clearSearchBtn = document.getElementById('clear-search');

clearSearchBtn.addEventListener('click', function () {
    window.location.href = '/orders';
}); 


const ordersTable = document.getElementById('ordersTable');

ordersTable.addEventListener('click', async function (event) {

    if (event.target.closest('.edit-button')) {
        const editButton = event.target.closest('.edit-button');
        const idOrder = editButton.dataset.id;
        const status = editButton.dataset.status;


        if (status != 'pendiente') {
            errorAlert({
                title: 'No puedes modificar este pedido',
                text: "Este pedido ya fue procesado. No puedes modificarlo"
            });
            return;
        }

        window.location.href = 'orders/edit/' + idOrder;
    }


    if (event.target.closest('.delete-button')) {
        const deleteButton = event.target.closest('.delete-button');
        const idOrder = deleteButton.dataset.id;
        const status = deleteButton.dataset.status;

        if (status !== 'rechazado') {
            errorAlert({
                title: 'No puedes eliminar este pedido',
                text: "Solo puedes eliminar pedidos rechazados  "
            });
            return;
        }

        const userResponse = await confirmAction({
            title: '¿Quienes eliminar este pedido?',
            text: 'No podras recuperar el registro',
            icon: 'warning',
            action: 'Eliminar pedido'
        });


        if (!userResponse.isConfirmed)
        {
            return;
        }

        const response = await deleteResource(idOrder, 'orders');

        if (response.errors)
        {
            if (Object.keys(response.errors).length === 1)
            {
                errorAlert({title: 'Error', text: response.message});
                return;
            }

            showValidationErrors(response.errors);
            return;
        }

        if (response.error)
        {
            errorAlert({title: 'Error', text: response.message});
            return;
        }

        const idRow = `row-order-${idOrder}`;

        successAlert({title: 'Pedido eliminado', text: response.message});
        deleteRow(idRow);
    }
});


/*
const editButton = document.getElementById('edit-button');
const idOrder = editButton.dataset.id;
const status = editButton.dataset.status;

editButton.addEventListener('click', function () {

    console.log(status);

    if (status != 'pediente') {
        errorAlert({
            title: 'No puedes modificar este pedido',
            text: "Este pedido ya fue procesado. No puedes modificarlo"
        });
        return;
    }

    window.location.href = 'orders/edit/' + idOrder;

});
*/
