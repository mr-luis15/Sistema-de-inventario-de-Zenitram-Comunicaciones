export function showSpanStatus(status, span) {

    span.classList.remove('badge-success', 'badge-danger', 'badge-warning');

    switch (status) {
        case 'Activo':
        case 'completado':
        case 'aprobado':
            span.classList.add('badge-success');
            break;
        case 'No activo':
        case 'Terminado':
        case 'cancelado':
        case 'rechazado':
            span.classList.add('badge-danger');
            break;
        case 'Sin categoría':
        case 'Sin proveedor':
        case 'Suspendido':
        case 'pendiente':
            span.classList.add('badge-gray');
        default:
            span.classList.add('badge-warning');
    }
}
