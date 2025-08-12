import { createResource, getList } from "../../api/apiFetch.js";
import { areAllFieldsFilled } from "../../components/modals.js";
import { confirmAction, errorAlert, successAlert } from "../../components/alert.js";
import { showValidationErrors } from "../../utils/showValidationErrors.js";
import { statusListener } from "../../utils/Listeners.js";


const module = 'orders';
const btnSubmit = document.getElementById('btn-submit-form');

const addProductModal = document.getElementById('add-product-modal');
const clienteSelect = document.getElementById('client');


const productSelect = document.getElementById('product-select');
const quantityProductInput = document.getElementById('quantity-product');
const priceProductInput = document.getElementById('price-product');
const btnAddProduct = document.getElementById('add-product-btn');
let selectedProduct = null;


let productsData = [];



const addedProductsDiv = document.getElementById('added-products');
const totalPay = document.getElementById('total-pay');
let totalPagar = 0;


const addProduct = document.getElementById('add-product');
const btnCloseModal = document.getElementById('btn-close-modal');


document.addEventListener('DOMContentLoaded', async function () {

    const clients = await getList('users/clients');
    const products = await getList('products');

    cargarClientes(clients);
    cargarProductos(products);
});




addProduct.addEventListener('click', function () {
    quantityProductInput.value = '';
    quantityProductInput.placeholder = 'Stock disponible: ';
    priceProductInput.value = '';
    productSelect.value = '';
    addProductModal.style.display = 'flex';
});

btnCloseModal.addEventListener('click', function () {
    addProductModal.style.display = 'none';
});







productSelect.addEventListener('change', function () {

    const option = this.selectedOptions[0];
    selectedProduct = option;

    if (option && option.value) {
        quantityProductInput.placeholder = `Stock disponible: ${option.dataset.stock}`;
        priceProductInput.value = option.dataset.price;

    } else {
        quantityProductInput.placeholder = 'Stock disponible: ';
        priceProductInput.value = '';
    }

    btnAddProduct.onclick = addProductToList;

});





function addProductToList() {
    const cantidadSolicitada = parseInt(quantityProductInput.value);
    const stockDelProducto = parseInt(selectedProduct.dataset.stock);
    const precioProducto = selectedProduct.dataset.price;
    const nombreProducto = selectedProduct.dataset.name;
    const productId = parseInt(selectedProduct.dataset.id);


    if (!cantidadSolicitada || cantidadSolicitada < 1) {
        alert('Debes agregar al menos una unidad');
        return;
    }

    if (cantidadSolicitada > stockDelProducto) {
        alert('No puedes pedir mas productos de los disponibles');
        return;
    }


    const existingProduct = document.getElementById('product-item-' + productId);


    if (existingProduct) {
        alert('Este producto ya está agregado. Para cambiar la cantidad, elimínalo y vuelve a agregarlo.');
        return;
    }

    let subtotal = cantidadSolicitada * precioProducto;
    subtotal = parseFloat(subtotal);


    // Agregamos el objeto al array de objetos
    productsData.push({
        id: productId,
        quantity: cantidadSolicitada
    });



    const productItem = document.createElement('div');
    productItem.className = 'producto-item';
    productItem.id = 'product-item-' + productId;
    productItem.innerHTML = `
                <div class="producto-info">
                    <div class="producto-nombre">${nombreProducto}</div>
                    <div class="producto-detalle">
                        ${cantidadSolicitada} x $${precioProducto} = $${subtotal}
                    </div>
                </div>
                <button class="btn btn-outline-danger delete-product" type="button" data-subtotal="${subtotal}" data-id="${productId}">
                    <i class="fa-solid fa-trash-can"></i>
                </button>`;
    addedProductsDiv.appendChild(productItem);

    calcularPagoTotal(subtotal);

    addProductModal.style.display = 'none';

}



addedProductsDiv.addEventListener('click', function (e) {
    // Buscar el botón más cercano, no solo el target directo
    const deleteButton = e.target.closest('.delete-product');

    if (!deleteButton) {
        return;
    }

    const idButton = deleteButton.getAttribute('data-id');
    const subTotal = deleteButton.getAttribute('data-subtotal');
    const productItem = document.getElementById('product-item-' + idButton);
    productItem.remove();


    // Eliminamos el registro del producto mediante el ID del mismo
    productsData = productsData.filter(producto => producto.id !== parseInt(idButton));

    calcularPagoTotal(-parseFloat(subTotal));
});



function calcularPagoTotal(subtotal) {
    totalPagar += subtotal;
    totalPay.value = totalPagar.toFixed(2);
}





btnSubmit.addEventListener('click', async function () {
    addOrder();
})




async function addOrder() {

    const userResponse = await confirmAction({
        title: '¿Quieres confirmar este pedido?',
        text: 'Una vez que lo aceptes se registrará el pedido',
        action: 'Registrar',
        icon: 'question'
    });


    if (!userResponse.isConfirmed) {
        return;
    }


    const saleData = {
        client_id: clienteSelect.value,
        products: productsData
    };

    console.log(saleData);

    if (areAllFieldsFilled(saleData)) {
        return;
    }

    const response = await createResource(saleData, module, csrfToken);

    if (response.errors) {
        showValidationErrors(response.errors);
        return;
    }

    if (response.error) {
        errorAlert({ title: 'Error', text: response.message });
        return;
    }

    // console.log(response);
    // successAlert({title: 'Realizado', text: 'La venta se ha asignado con exito'});
    // console.log(response);

    window.location.href = `/orders/${response.order.id}`;
}








// Cargar clientes
function cargarClientes(clients) {
    clienteSelect.innerHTML = '<option value="">Seleccione un cliente</option>';
    clients.data.forEach(client => {
        const option = document.createElement('option');
        option.value = client.id;
        option.textContent = client.name;
        clienteSelect.appendChild(option);
    });
}





// Cargar productos
function cargarProductos(products) {
    productSelect.innerHTML = '<option value="">Seleccione un producto...</option>';
    products.data.forEach(product => {
        const option = document.createElement('option');
        option.value = product.id;
        option.textContent = product.name.trim();
        option.dataset.price = product.price.trim();
        option.dataset.name = product.name.trim();
        option.dataset.stock = product.stock;
        option.dataset.id = product.id;
        productSelect.appendChild(option);
    });
}




