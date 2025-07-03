





/**
 * Modificarla para que tambien acepte 
 * el identificador de tabla ('user', 'product', 'venta' etc) 
 */
function deleteRow(id) {
    const idRow = 'row-user-' + id;
    const row = document.getElementById(idRow);
    row.remove();
}







function phoneFormated(phone) {

    const array = phone.textContent.split('');
    let phoneFormated = "";

    for (let i = 0; i < array.length; i++) {
        if (i != 3 && i != 6) {
            phoneFormated += array[i];
        } else {
            phoneFormated += ` ${array[i]}`;
        }
    }

    return phoneFormated;
}









/**
 * Listener para escuchar los 
 * botones de eliminar usuarios
 */

document.addEventListener('click', async function (e) {

    const button = e.target.closest('.delete-user-button');
    if (!button) return;

    const userId = button.getAttribute('data-user-id');
    if (!userId) return;

    button.disabled = true;

    const userResponse = await deleteAction({
        title: 'Eliminar usuario',
        text: 'No podras recuperarlo',
        icon: 'warning'
    });

    if (!userResponse.isConfirmed) {
        button.disabled = false;
        return;
    }

    const response = await deleteUser(userId);

    if (!response) {
        customAlert({
            title: 'Error',
            text: 'Usuario no encontrado',
            icon: 'error'
        });
        return;
    }

    customAlert({
        title: 'Eliminado',
        text: response.message,
        icon: 'success'
    });

    deleteRow(userId);
    return;
});







/**
     * Vamos a mostrar un modal con la informacion del 
     * usuario seleccionado y el boton de desactivar 
     * el usuario
     * */

/**
 * ACTUALIZAR ESTA FUNCION Y DIVIDIRLA EN DOS UNA QUE TRAIGA LOS DATOS DE FORMA ASINCRONA Y 
 * OTRA QUE LO INSERTE EN LOS TEXTOS DEL MODAL, PARA REUTILIZAR LA FUNCION DE OBTENER USUARIO  
 */



async function viewUser(id) {

    const userFields = {
        name: document.getElementById('name-user'),
        email: document.getElementById('email-user'),
        phone: document.getElementById('phone-user'),
        role: document.getElementById('role-user'),
        prefix: document.getElementById('prefix-user'),
        status: document.getElementById('status-user')
    };

    const route = document.getElementById('route-email-user');
    const data = await getUser(id);

    for (const key in userFields) {
        if (data[key]) {
            userFields[key].innerText = data[key];
            if (key === 'status') {
                showSpanStatus(data[key].trim(), userFields[key]);
            }
        }
    }

    route.href = `/email/${id}`;
    userFields.phone.innerText = phoneFormated(userFields['phone']);

    const modal = new bootstrap.Modal(document.getElementById('userModal'));
    modal.show();
}









/**
* si uso userFields[key] podemos acceder al
* objeto del elemento HTML y modificar las
* propiedades
* 
* si usamos key, accedemos a la clave del 
* array de elementos, no al alemento en si
* 
* podemos usar userFields[key].id === 'status-user'
* 
* */


document.addEventListener('DOMContentLoaded', function () {

    // Listener para marcar loss status de los usuarios 
    const statusSpan = document.querySelectorAll('.status-badge');

    statusSpan.forEach(span => {
        const textStatus = span.textContent.trim();
        showSpanStatus(textStatus, span);
    });


    // Listener para dar formaato a los telefonos de los usuarios
    const phoneTd = document.querySelectorAll('.phone-td');

    phoneTd.forEach(td => {
        td.innerText = phoneFormated(td);
    })
});






function showSpanStatus(status, span) {

    span.classList.remove('badge-success', 'badge-danger', 'badge-warning');

    switch (status) {
        case 'Activo':
            span.classList.add('badge-success');
            break;
        case 'No activo':
            span.classList.add('badge-danger');
            break;
        default:
            span.classList.add('badge-warning');
    }
}










/**
 * Listener para ver la contraseña
 */
document.querySelectorAll('.toggle-password').forEach(function (icon) {
    icon.addEventListener('click', function () {
        const input = this.previousElementSibling;
        if (input.type === 'password') {
            input.type = 'text';
            this.innerHTML = '<i class="fas fa-eye-slash"></i>';
        } else {
            input.type = 'password';
            this.innerHTML = '<i class="fas fa-eye"></i>';
        }
    });
});






/**
 * Show edit modal
 */

