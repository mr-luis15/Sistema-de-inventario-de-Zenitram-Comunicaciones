export function customAlert({ title, text, icon }) {
    Swal.fire({ title, text, icon });
}


export function successAlert({title, text}) {
    Swal.fire({ title, text, icon: 'success' });
}

export function errorAlert({title, text}) {
    Swal.fire({ title, text, icon: 'error' });
}


export function warningAlert({title, text})
{
    Swal.fire({ title, text, icon: 'warning'});
}


export async function confirmAction({ title, text, icon, action }) {
    return Swal.fire({
        title: title,
        text: text,
        icon: icon,
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: action,
        cancelButtonText: "Cancelar"
    });
}
