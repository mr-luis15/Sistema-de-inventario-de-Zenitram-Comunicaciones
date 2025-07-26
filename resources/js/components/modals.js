export function showModal(id) {
    const modal = new bootstrap.Modal(document.getElementById(id));
    modal.show();
}

export function hideModal(id) {
    const modal = bootstrap.Modal.getInstance(document.getElementById(id));
    modal.hide();
}

export function clearModal(modal) {

    for (let key in modal) {
        modal[key].value = '';
    }

}

export function getValuesModal(fieldsModal) {

    let object = {};

    for (let key in fieldsModal) {
        Object.assign(object, { [key]: fieldsModal[key].value });
    }

    return object;
}