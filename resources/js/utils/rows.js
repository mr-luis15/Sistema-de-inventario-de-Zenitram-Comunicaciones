import { phoneFormated } from "./phoneFormated";
import { showSpanStatus } from "./showStatusSpan";



export function updateRow(data, idRow, columns, specialOptions = {}) {
    const row = document.getElementById(idRow);
    if (!row) {
        console.error(`Row with id ${idRow} not found.`);
        return;
    }

    const celdas = row.getElementsByTagName('td');

    columns.forEach((key, index) => {
        const celda = celdas[index];
        const valor = data[key];
        specialOptionsAction(specialOptions[key], celda, valor);
    });
}




export function deleteRow(idRow) {
    const row = document.getElementById(idRow);
    row.remove();
}





export function addRow(data, idTable, columns, specialOptions) {
    const table = document.getElementById(idTable);
    const dataId = data['id'];
    const idRow = `row-${idTable}-${dataId}`;

    const row = table.insertRow(1);
    row.id = idRow;

    columns.forEach((key) => {
        const cel = row.insertCell();
        const value = data[key];
        specialOptionsAction(specialOptions[key], cel, value);
    });


    const celActions = row.insertCell();
    const editBtn = makeActionBtn('action-btn btn btn-sm btn-outline-success', 'fa-edit', dataId, 'edit');
    const deleteBtn = makeActionBtn('action-btn btn btn-sm btn-outline-danger', 'fa-trash', dataId, 'delete');

    const buttonGroup = document.createElement('div');
    buttonGroup.classList.add('button-group');
    buttonGroup.append(editBtn, deleteBtn);
    celActions.appendChild(buttonGroup);
}


function makeActionBtn(cssClasses, faIconClass, dataId, action) {
    const button = document.createElement('button');
    button.className = cssClasses;
    button.setAttribute('data-id', dataId);
    button.setAttribute('data-action', action);

    const icon = document.createElement('i');
    icon.className = `fas ${faIconClass}`;
    button.appendChild(icon);

    return button;
}





function specialOptionsAction(option, cel, value) {
    switch (option) {
        case 'status':
            cel.innerText = '';
            const span = document.createElement('span');
            span.textContent = value;
            span.classList.add('status-badge');
            cel.appendChild(span);
            showSpanStatus(value, span);
            break;
        case 'phone':
            cel.textContent = value;
            cel.textContent = phoneFormated(cel);
            break;
        case 'price':
            cel.textContent = '$' + value ?? '';
            break;
        case 'speed':
            cel.textContent = value + ' MB';
            break;
        default:
            cel.textContent = value ?? '';
            break;
    }
}
