export function showSpanStatus(status, span) {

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