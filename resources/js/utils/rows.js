import { phoneFormated } from "./phoneFormated";
import { showSpanStatus } from "./showStatusSpan";





export function updateRow(userData, id) {
    const idRow = 'row-user-' + id;
    const row = document.getElementById(idRow);
    const celdas = row.getElementsByTagName('td');

    const nombreCeldas = ['name', 'email', 'status', 'phone', 'role'];

    nombreCeldas.forEach((key, index) => {
        const celda = celdas[index];
        const valor = userData[key];

        switch (key) {
            case 'status':
                celda.innerHTML = ''; // Limpia el contenido anterior
                const span = document.createElement('span');
                span.classList.add('status-badge');
                span.textContent = valor;
                celda.appendChild(span);
                showSpanStatus(valor, span); // Tu función existente
                break;

            case 'phone':
                celda.textContent = phoneFormated(celda);
                break;

            default:
                celda.textContent = valor;
        }
    });
}










export function deleteRow(id) {
    const idRow = 'row-user-' + id;
    const row = document.getElementById(idRow);
    row.remove();
}

export function addRow(userData, idTable) {

    const table = document.getElementById(idTable);
    const userId = userData['id'];
    const idRow = `row-user-${userId}`;

    const row = table.insertRow(1);
    row.id = idRow;

    const camposPermitidos = ['name', 'email', 'status', 'phone', 'role'];
    const camposTextoPlano = ['name', 'email', 'role'];

    camposPermitidos.forEach(campo => {

        const cel = row.insertCell();

        if (camposTextoPlano.includes(campo)) {
            cel.textContent = userData[campo];
        }

        switch (campo) {

            case 'phone':
                cel.textContent = userData[campo];
                cel.classList.add('phone-td');
                cel.textContent = phoneFormated(cel);
                break;

            case 'status':
                const span = document.createElement('span');
                span.textContent = userData[campo];
                span.classList.add('status-badge');
                cel.appendChild(span);
                showSpanStatus(span.textContent, span);
                break;
        }
    });


    // Agregar los botones
    let celActions = row.insertCell();

    const viewBtn = makeActionBtn('action-btn btn btn-sm btn-outline-primary view-user-button', 'fa-eye', userId);
    const editBtn = makeActionBtn('action-btn btn btn-sm btn-outline-success edit-user-button', 'fa-edit', userId);
    const deleteBtn = makeActionBtn('action-btn btn btn-sm btn-outline-danger delete-user-button', 'fa-trash', userId);

    const buttonGroup = document.createElement('div');
    buttonGroup.classList.add('button-group');
    buttonGroup.append(viewBtn, editBtn, deleteBtn);
    celActions.appendChild(buttonGroup);
}


function makeActionBtn(cssClasses, faIconClass, dataId) {
    const button = document.createElement('button');
    button.className = `${cssClasses}`;
    button.setAttribute('data-user-id', dataId);

    const icon = document.createElement('i');
    icon.className = `fas ${faIconClass}`;
    button.appendChild(icon);

    return button;
}

