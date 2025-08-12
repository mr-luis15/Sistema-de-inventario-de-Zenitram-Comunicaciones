import {warningAlert} from "./alert.js";

export function showModal(id) {
    const modal = new bootstrap.Modal(document.getElementById(id));
    modal.show();
}

export function hideModal(id) {
    const modal = bootstrap.Modal.getInstance(document.getElementById(id));
    modal.hide();
}

export function clearModal(modal)
{
    // console.log(modal);
    for (let key in modal)
    {
        // console.log(key);
        if (modal[key] instanceof HTMLSelectElement)
        {
            modal[key].value = 'none';
        } else {
            modal[key].value = '';
        }
    }
}



export function areAllFieldsFilled(fieldsModal)
{

    for (let key in fieldsModal)
    {
        /*  || key !== 'suscription_number' */

        /* console.log(key + ' : ' + fieldsModal[key]); */

        if ((key !== 'id' && !fieldsModal[key]) || (fieldsModal[key] === 'none' && key !== 'id'))
        {
            warningAlert({
                title: 'Cuidado',
                text: 'Debes llenar todos los campos del formulario'
            });
            return true;
        }
    }

    return false;
}




export function getValuesModal(fieldsModal) {

    let object = {};

    for (let key in fieldsModal) {
        Object.assign(object, { [key]: fieldsModal[key].value });
    }

    return object;
}
