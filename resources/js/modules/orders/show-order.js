import {confirmAction, customAlert, errorAlert, successAlert} from "../../components/alert.js";
import {updateResource} from "../../api/apiFetch.js";
import {showValidationErrors} from "../../utils/showValidationErrors.js";


const module = 'orders';
const btnSubmit = document.getElementById('btn-submit-modal');
const selectStatus = document.getElementById('status-modal');
const editOrderButton = document.getElementById('edit-order');


document.addEventListener('DOMContentLoaded', function () {

    if (orderStatus === 'aprobado' || orderStatus === 'rechazado') {
        selectStatus.disabled = true;
        btnSubmit.disabled = true;
    }

    /*
    if (orderStatus === 'rechazado') {
        removeElementsIfIsRejected();
    }

    if (orderStatus === 'aprobado') {
        setElementsIfIsApprove();
    }
        */

});



function setElementsIfIsApprove() {
    selectStatus.remove();
    btnSubmit.textContent = 'Ver venta';
    btnSubmit.location.herf = '/sales/'
}



function removeElementsIfIsRejected() {
    btnSubmit.remove();
    selectStatus.remove();
    editOrderButton.remove();
}



btnSubmit.addEventListener('click', async function() {

    const status = {
        status: selectStatus.value
    };


    if (selectStatus.value != 'aprobado' && selectStatus.value != 'rechazado') {
        customAlert({
            title: 'Cuidado',
            text: 'El pedido solo puede tener un estatus aprovado o rechazado. Por favor escoge un estatus valido',
            icon: 'warning'
        });

        return;
    }


    const userResponse = await confirmAction({
        title: '¿Quieres cambiar el estatus de este pedido?',
        text: 'Si aceptas el pedido se convertirá en una venta y se descontará del stock de los productos',
        icon: 'warning',
        action: 'Aceptar'
    });


    if (!userResponse.isConfirmed) {
        return;
    }


    const response = await updateResource(status, idOrder, module);


    if (response.errors) {

        if ( Object.keys(response.errors.status).length === 1) {
            errorAlert({title: 'Error', text: response.message});
            return;
        }

        showValidationErrors(response.errors);
        return;
    }

    if (response.error) {
        errorAlert({title: 'Error', text: response.message});
        return;
    }

    changeStatusBadgeInvoice(response.status);

    if (response.status === 'aprobado') {
        window.location.href = `/sales/sale/${response.sale_id}`;
    }

    if (response.status === 'rechazado') {
        successAlert({title: response.status.toUpperCase(), text: response.message});
        removeElementsIfIsRejected();
    }

});




function changeStatusBadgeInvoice(status) {

    const statusBadge = document.getElementById('status-invoice');
    const oldStatus = statusBadge.dataset.status;

    statusBadge.classList.remove('status-' + oldStatus);
    statusBadge.classList.add('status-' + status);
    statusBadge.textContent = status.toUpperCase();

    statusBadge.dataset.status = status;

}

