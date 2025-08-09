import {getResource} from "../api/apiFetch";


const generateInvoiceButton = document.getElementById('btn-generate-invoice');
const invoiceModal = document.getElementById('invoice-modal');
const closeInvoiceModal = document.getElementById('close-invoice-modal');


closeInvoiceModal.addEventListener('click', function() {
    invoiceModal.style.display = 'none';
});



generateInvoiceButton.addEventListener('click', function () {
    invoiceModal.style.display = 'flex';
});


/*
// Botones para la tabla de ventas
const salesTable = document.getElementById('saleTable');

salesTable.addEventListener('click', async function (e) {
    
    const button = e.target.closest('.show-invoice');
    if (!button) return;

    const saleId = button.dataset.id;
    const module = 'sales/invoice'


    const response = await getResource(saleId, module);
    console.log(response);
});


const invoiceFields = {
    sale_number: document.getElementById('sale-number'),
    created_at: document.getElementById('created-at-date'),
    client_name: document.getElementById('client-name'),
    client_email: document.getElementById('client-email'),
    detail_product_name: document.getElementById('detail-product-name'),
    detail_quantity: document.getElementById('detail-quantity'),
    detail_unit_price: document.getElementById('detail-unit-price'),
    detail_subtotal: document.getElementById('detail-subtotal'),
    sale_total: document.getElementById('sale-total')
}


function putDataInInvoice(invoiceData) 
{

    invoiceFields.number_sale.textContent = invoiceData.sale_number;
    invoiceFields.created_at.textContent = invoiceData.created_at;
    invoiceFields.client_name.textContent = invoiceData.client.name;
    invoiceFields.client_email.textContent = invoiceData.clint.email;
    invoiceFields.detail_product_name.textContent = invoiceData.details.product.name

}
*/