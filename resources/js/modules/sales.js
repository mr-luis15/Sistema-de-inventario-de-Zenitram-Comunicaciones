import {salesFieldsModal} from "../data/salesData.js";
import {showModal} from "../components/modals.js";
import {statusListener, tagElement} from "../utils/Listeners.js";
import {getClients} from "../api/users.js";
import {insertDataInOptionsArray} from "../utils/insertDataInOptions.js";
import {getProducts} from "../api/products.js";


const idTable = 'saleTable';
const idModal = 'form-sale-modal';
const modal = document.getElementById(idModal);
const btnSubmit = document.getElementById('btn-submit-modal');
const title = document.getElementById('title-modal');


document.addEventListener('DOMContentLoaded', async function () {
    tagElement();
    statusListener();

    const clientData = await getClients();
    const productsData = await getProducts();

    insertDataInOptionsArray(salesFieldsModal.client_id, clientData, 'cliente');
    insertDataInOptionsArray(salesFieldsModal.product_id, productsData, 'producto');
})



function showCreateSaleModal()
{
    title.textContent = 'Registrar venta';
    btnSubmit.textContent = 'Registrar venta';
    showModal(idModal);
}

window.showCreateSaleModal = showCreateSaleModal;
