import { getList, updateResource } from "../../api/apiFetch";
import { confirmAction, errorAlert } from "../../components/alert";



document.addEventListener('DOMContentLoaded', async function () {
    loadProducts();
});






// Buttons
const sendOrderData = document.getElementById('btn-edit-order');
const addProductBtn = document.getElementById('add-product-btn');
const openModalBtn = document.getElementById('open-modal-btn');
const closeModalBtn = document.getElementById('close-modal-btn');

// Modal
const addProductModal = document.getElementById('add-product-modal');
const productSelect = document.getElementById('product-select');
const quantityProductInput = document.getElementById('quantity-product');
const priceProductInput = document.getElementById('price-product');
let selectedProductOption = null;


const addedProductsDiv = document.getElementById('added-products');
const totalInput = document.getElementById('total-pay');


// Buttons listeners
openModalBtn.addEventListener('click', function () {
    openModal(addProductModal);
});

closeModalBtn.addEventListener('click', function () {
    closeModal(addProductModal);
});






// Listener para enviar los datos
sendOrderData.addEventListener('click', async function () {
    editOrder();
});








// Listener de productos agregados
addedProductsDiv.addEventListener('click', function (event) {

    if (event.target.closest('.delete-product')) 
    {
        const button = event.target.closest('.delete-product');
        const idProduct = button.dataset.id;
        const productItem = document.getElementById('product-item-' + idProduct);

        // Eliminamos el producto del array de productos
        productsSelected = productsSelected.filter(product => product.id !== parseInt(idProduct));

        // console.log(productsSelected);

        productItem.remove();
    }

    if (event.target.closest('.update-product'))
    {
        const button = event.target.closest('.update-product');
        console.log(button.dataset);
    }    

});










// Select listeners
productSelect.addEventListener('change', function () {
    const selectedProduct = this.options[this.selectedIndex];

    if (!selectedProduct.value || selectedProduct.value === 'none') {
        selectedProductOption = null;
        return;
    }

    putProductDataInInput(selectedProduct);
    selectedProductOption = selectedProduct;

});



addProductBtn.addEventListener('click', function (event) {

    const productId = parseInt(selectedProductOption.dataset.id);

    if (isProductAdded(productId)) {
        alert('Este producto ya fue agregado');
        return;
    }


    if (!selectedProductOption || selectedProductOption.value === 'none') {
        alert('Tienes que escoger un producto');
        return;
    }

    const quantity = parseInt(quantityProductInput.value);
    const stock = parseInt(selectedProductOption.dataset.stock);
    const price = parseFloat(selectedProductOption.dataset.price);

    if (!quantity || stock < quantity) {
        alert('La cantidad a escoger no puede ser menor al stock del producto');
        return;
    }


    /**
     * RECORDATORIO: METODO toFixed() devuelve un string
     */

    const product = {
        id: productId,
        name: selectedProductOption.dataset.name,
        stock: selectedProductOption.dataset.stock,
        price: selectedProductOption.dataset.price,
        subtotal: parseFloat(quantity * price)
    };


    // Intentamos agregar el nuevo producto
    const productItem = document.createElement('div');
    productItem.className = 'producto-item';
    productItem.id = `product-item-${product.id}`;

    productItem.innerHTML = `<div class="producto-info">
                    <div class="producto-nombre">${product.name}</div>
                    <div class="producto-detalle">
                        ${quantity} x $${product.price} = $${product.subtotal.toFixed(2)}
                    </div>
                </div>
                
                
                <button class="btn btn-outline-danger delete-product" type="button" data-subtotal="${product.subtotal}" data-id="${product.id}">
                    <i class="fa-solid fa-trash-can"></i>
                </button>`;
    addedProductsDiv.appendChild(productItem);

    calcularPagoTotal(product.subtotal);

    // Intentaremos agregar el producto recien agregado
    productsSelected.push({id: parseInt(product.id), quantity: quantity});

    closeModal(addProductModal);
});
















// Funciones

// 1. Abrir y cerrar modal
function openModal(idModal) {
    productSelect.value = '';
    quantityProductInput.value = '';
    quantityProductInput.placeholder = 'Stock: disponible:';
    priceProductInput.value = '';
    idModal.style.display = 'flex';
}

function closeModal(idModal) {
    idModal.style.display = 'none';
}



// Preguntar si el producto ya fue agregado
function isProductAdded(productId)
{
    if (productsSelected.find(product => product.id === productId))
    {
        return true;
    }

    return false;
}



// Cargar productos
async function loadProducts() {

    const response = await getList('products');

    for (let key in response.data) {
        const option = document.createElement('option');

        option.value = response.data[key].id;
        option.dataset.id = response.data[key].id;
        option.textContent = response.data[key].name;
        option.dataset.price = response.data[key].price;
        option.dataset.name = response.data[key].name;
        option.dataset.stock = response.data[key].stock;
        productSelect.appendChild(option);
    }

}


function putProductDataInInput(productOptionSelected) {
    quantityProductInput.placeholder = `Stock disponible: ${productOptionSelected.dataset.stock}`;
    priceProductInput.value = productOptionSelected.dataset.price;
}



function calcularPagoTotal(subtotal) {
    let total = parseFloat(totalInput.value);
    total += subtotal;

    totalInput.value = total.toFixed(2);
}






// API function

async function editOrder() {

    const userResponse = await confirmAction({
        title: '¿Quieres modificar este pedido?',
        text: 'Presiona modificar para continuar',
        action: 'Modificar',
        icon: 'question'
    });


    if (!userResponse.isConfirmed) {
        return;
    }



    const order = document.getElementById('order-id');
    const orderId = order.value;
    const client = document.getElementById('client');

    const orderData = {
        client_id: client.value,
        products: productsSelected
    }

    const response = await updateResource(orderData, orderId, 'orders');

    console.log(response);

    if (response.error)
    {
        errorAlert({title: 'Error', text: response.message});
        return;
    }

    window.location.href = '/orders/' + response.order.id
    console.log(response);
}


