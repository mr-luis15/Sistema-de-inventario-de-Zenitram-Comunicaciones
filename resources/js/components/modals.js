export function showModal(id) {
    const modal = new bootstrap.Modal(document.getElementById(id));
    modal.show();
}

export function hideModal(id) {
    const modal = bootstrap.Modal.getInstance(document.getElementById(id));
    modal.hide();
}
