export function customAlert({ title, text, icon }) {
    Swal.fire({ title, text, icon });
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