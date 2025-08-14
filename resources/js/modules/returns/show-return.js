import { confirmAction, errorAlert, warningAlert } from "../../components/alert";
import { modifyResource } from "../../api/apiFetch";



let statusSelected;

const btnChangeStatus = document.getElementById('btn-change-status');

if (btnChangeStatus) {

    btnChangeStatus.addEventListener('click', async function () {

        let userResponse;

        if (statusSelected === 'pendiente') {
            warningAlert({
                title: 'Cuidado',
                text: 'Debes escoger un estatus aprobado o no aprobado'
            });
            return;
        }

        switch (statusSelected) {
            case 'aprobado':
                userResponse = await confirmAction({
                    title: '¿Quieres aprobar esta devolución?',
                    text: 'Si apruebas esta devolución se regresarán los productos al inventario',
                    icon: 'warning',
                    action: 'Aprobar'
                });
                break;

            case 'rechazado':
                userResponse = await confirmAction({
                    title: '¿Quieres rechazar esta devolución?',
                    text: 'Si aceptas la devolución será cancelada.',
                    icon: 'warning',
                    action: 'Cancelar'
                });
                break;

            default:
                warningAlert({
                    title: 'Cuidado',
                    text: 'Debes escoger un estatus válido'
                });
                return;
        }



        if (!userResponse.isConfirmed) {
            return;
        }

        const status = { status: statusSelected };
        const response = await modifyResource(status, idReturn, 'returns');

        console.log(response);

        if (response.error) {
            errorAlert({ title: 'Error', text: response.message });
            return;
        }

        location.reload();
    });

}



const returnStatusSelect = document.getElementById('return-status-select');

if (returnStatusSelect) {
    returnStatusSelect.addEventListener('change', function (event) {
        statusSelected = event.target.value;
    });

}




const showInvoiceBtn = document.getElementById('show-invoice-btn');
const closeInvoiceModal = document.getElementById('close-invoice-modal');

if (showInvoiceBtn) {
    showInvoiceBtn.addEventListener('click', function () {

        const invoiceModal = document.getElementById('invoice-modal');
        invoiceModal.style.display = 'flex';

    });
}


if (closeInvoiceModal) {
    closeInvoiceModal.addEventListener('click', function () {

        const invoiceModal = document.getElementById('invoice-modal');
        invoiceModal.style.display = 'none';

    });
}