import {confirmAction, errorAlert, successAlert} from "../../components/alert.js";
import {modifyResource} from "../../api/apiFetch.js";
import {areAllFieldsFilled} from "../../components/modals.js";


const completeServiceBtn = document.getElementById('complete-service-button');
const cancelServiceBtn = document.getElementById('cancel-service-button');
const serviceStatus = document.getElementById('service-status');
const reprogramServiceBtn = document.getElementById('reprogram-service-button');


if (reprogramServiceBtn)
{
    const reprogramModal = document.getElementById('reprogram-service-modal');
    const closeModalBtn = document.getElementById('btn-close-modal-reprogram');
    const reprogramBtn = document.getElementById('reprogram-button');
    const idService = reprogramBtn.dataset.id;

    reprogramServiceBtn.addEventListener('click', function () {
        reprogramModal.style.display = 'flex';
    });

    closeModalBtn.addEventListener('click', function () {
       reprogramModal.style.display = 'none';
    });


    reprogramBtn.addEventListener('click', async function () {
        setServiceAsReprogramed(idService);
    });




    // Funcion para marcar el servicio como reprogramado
    async function setServiceAsReprogramed(idService)
    {
        const reprogramedServiceData = {
            collaborator_observations: document.getElementById('collaborator-observations-reprogram').value,
            scheduled_date: document.getElementById('scheduled-date-input').value,
            scheduled_time: document.getElementById('scheduled-time-input').value,
            status: 'reprogramado'
        }

        if (areAllFieldsFilled(reprogramedServiceData))
        {
            return;
        }

        const response = await modifyResource(reprogramedServiceData, idService, 'services');

        if (response.status >= 400 && response.status <= 600 && response.error === true)
        {
            errorAlert({title: 'Hubo un error', text: response.message});
            return;
        }

        window.location.reload();
    }
}


if (completeServiceBtn)
{
    const completeModal = document.getElementById('complete-service-modal');
    const closeModalBtn = document.getElementById('btn-close-modal-complete');
    const completeBtn = document.getElementById('complete-button');
    const idService = completeBtn.dataset.id;

    completeServiceBtn.addEventListener('click', async function () {
        completeModal.style.display = 'flex';
    });

    closeModalBtn.addEventListener('click', function () {
        completeModal.style.display = 'none';
    });


    completeBtn.addEventListener('click', async function () {
        setServiceAsComplete(idService);
    });


    // Funcion para marcar el servicio como completado
    async function setServiceAsComplete(idService)
    {
        const completeServiceData = {
            collaborator_observations: document.getElementById('collaborator-observations-complete').value,
            status: 'completado'
        }

        if (areAllFieldsFilled(completeServiceData))
        {
            return;
        }

        const response = await modifyResource(completeServiceData, idService, 'services');

        if (response.status >= 400 && response.status <= 600 && response.error === true)
        {
            errorAlert({title: 'Hubo un error', text: response.message});
            return;
        }

        // console.log(response);

        window.location.reload();
    }
}










if (cancelServiceBtn)
{
    cancelServiceBtn.addEventListener('click', async function () {

        const userResponse = await confirmAction({
            title: '¿Queres cancelar este pedido?',
            text: 'Una vez cancelado no podras volver a manejarlo despues',
            icon: 'warning',
            action: 'Marcar como cancelado'
        });


        if (!userResponse.isConfirmed) {
            return;
        }

        const idService = this.getAttribute('data-id');
        changeStatusService(idService, 'cancelado');

        completeServiceBtn.remove();
        cancelServiceBtn.remove();
        reprogramServiceBtn.remove();
    });
}



async function changeStatusService (idService, statusService)
{
    const statusData = {status: statusService};
    const response = await modifyResource(statusData, idService, 'services');

    console.log(response);

    if (response.error)
    {
        errorAlert({title: 'Error', text: response.message});
        return;
    }

    if ((response.status >= 500) || (response.status >= 400 && response.status <= 499))
    {
        errorAlert({title: 'Error', text: 'Hubo un error inesperado'});
        return;
    }

    successAlert({title: 'Exito', text: response.message});
    serviceStatus.textContent = response.serviceStatus;
    serviceStatus.className = '';
    serviceStatus.className = 'status-badge-invoice status-' + response.serviceStatus;
}
