import { createResource } from "../../api/apiFetch";
import { confirmAction, errorAlert } from "../../components/alert";
import { areAllFieldsFilled } from "../../components/modals";



const btnSubmitForm = document.getElementById('btn-submit-form');

if (btnSubmitForm) {
    btnSubmitForm.addEventListener('click', async function () {

        const reason = document.getElementById('reason-input');
        const quantityInput = document.querySelectorAll('.quantity-input');
        const products = [];

        quantityInput.forEach(input => {
            const id = input.dataset.id;
            const quantity = input.value;
            products.push({ id: id, quantity: quantity });
        });

        const returnData = {
            sale_id: sale_id,
            reason: reason.value,
            products: products
        }

        if (areAllFieldsFilled(returnData)) {
            return;
        }

        const userResponse = await confirmAction({
            title: '¿Quieres registrar esta devolución?',
            text: 'La devolución se registrará con estatus PENDIENTE para posteriormente ser procesada',
            icon: 'question',
            action: 'Registrar'
        });

        if (!userResponse.isConfirmed) {
            return;
        }

        console.log(returnData);

        const response = await createResource(returnData, 'returns', csrfToken);

        console.log(response);

        if (response.errors) {

            if (Object.keys(response.errros).length === 1) {
                errorAlert({ title: 'Error', text: response.message });
                return;
            }

            showValidationErrors(response.errors);
            return;
        }

        if (response.error) {
            if (response.status >= 400 && response.status <= 500) {
                errorAlert({ title: 'Error', text: response.message });
                return;
            }
        }

        window.location.href = response.path;
    });
}






const clearSearhBtn = document.getElementById('clear-search');

clearSearhBtn.addEventListener('click', function () {
    window.location.href = "/returns/create"
});








const total_return_input = document.getElementById('total-return');
let total_return = 0.00;



function incrementValue(inputId) {
    const input = document.getElementById(inputId);
    const currentValue = parseInt(input.value) || 0;
    const maxValue = parseInt(input.max);
    const product_price = input.dataset.price;

    if (currentValue < maxValue) {
        input.value = currentValue + 1;
        total_return += parseFloat(product_price);
        total_return_input.value = total_return;
    }
}



window.incrementValue = incrementValue;

function decrementValue(inputId) {
    const input = document.getElementById(inputId);
    const currentValue = parseInt(input.value) || 0;
    const minValue = parseInt(input.min);
    const product_price = input.dataset.price;

    if (currentValue > minValue) {
        input.value = currentValue - 1;
        total_return -= parseFloat(product_price);
        total_return_input.value = total_return;
    }
}

window.decrementValue = decrementValue;