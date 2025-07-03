
/**
 * Alerta de mensaje
 */
function customAlert({title, text, icon}) {
    Swal.fire({
        title: title,
        text: text,
        icon: icon
    });
}


/**
 * alerta de pregunta 
 */
async function deleteAction({ title, text, icon }) {
    return Swal.fire({
        title: title,
        text: text,
        icon: icon,
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Eliminar",
        cancelButtonText: "Cancelar"
    });
}