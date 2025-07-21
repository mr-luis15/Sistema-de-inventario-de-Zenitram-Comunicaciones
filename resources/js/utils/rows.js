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

        if (specialOptions[key] === 'status') {
            celda.innerHTML = '';
            const span = document.createElement('span');
            span.classList.add('status-badge');
            span.textContent = valor;
            celda.appendChild(span);
            showSpanStatus(valor, span);
        } else if (specialOptions[key] === 'phone') {
            celda.textContent = valor;
            celda.textContent = phoneFormated(celda);
        } else {
            celda.textContent = valor ?? '';
        }
    });
}

// 
// 
// export function updateRow(userData, id) {
    // const idRow = 'row-user-' + id;
    // const row = document.getElementById(idRow);
    // const celdas = row.getElementsByTagName('td');
// 
    // const nombreCeldas = ['name', 'email', 'status', 'phone', 'role'];
// 
    // nombreCeldas.forEach((key, index) => {
        // const celda = celdas[index];
        // const valor = userData[key];
// 
        // switch (key) {
            // case 'status':
                // celda.innerHTML = '';
                // const span = document.createElement('span');
                // span.classList.add('status-badge');
                // span.textContent = valor;
                // celda.appendChild(span);
                // showSpanStatus(valor, span);
                // break;
// 
            // case 'phone':
               // Reemplazamos el textContent de 'phone' para que
               // la funcion phoneFormated() mpdifique el texto del telefono
                //recien actualizado                
                // celda.textContent = userData[key];
                // celda.textContent = phoneFormated(celda);
                // break;
// 
            // default:
                // celda.textContent = valor;
        // }
    // });
// }
// 
// 








export function deleteRow(idRow) {
    //const idRow = 'row-user-' + id;
    const row = document.getElementById(idRow);
    row.remove();
}





export function addRow(data, idTable, columns, specialOptions = {}) {
    const table = document.getElementById(idTable);
    const dataId = data['id'];
    const idRow = `row-${idTable}-${dataId}`;

    const row = table.insertRow(1);
    row.id = idRow;

    columns.forEach((key) => {
        const cel = row.insertCell();
        const value = data[key];

        if (specialOptions[key] === 'status') {
            const span = document.createElement('span');
            span.textContent = value;
            span.classList.add('status-badge');
            cel.appendChild(span);
            showSpanStatus(value, span);
        } else if (specialOptions[key] === 'phone') {
            cel.textContent = value;
            cel.textContent = phoneFormated(cel);
        } else {
            cel.textContent = value ?? '';
        }
    });

    // Si deseas agregar acciones (ver, editar, eliminar):
    if (specialOptions.actions !== false) {
        const celActions = row.insertCell();
        const viewBtn = makeActionBtn('action-btn btn btn-sm btn-outline-primary view-button', 'fa-eye', dataId);
        const editBtn = makeActionBtn('action-btn btn btn-sm btn-outline-success edit-button', 'fa-edit', dataId);
        const deleteBtn = makeActionBtn('action-btn btn btn-sm btn-outline-danger delete-button', 'fa-trash', dataId);

        const buttonGroup = document.createElement('div');
        buttonGroup.classList.add('button-group');
        buttonGroup.append(viewBtn, editBtn, deleteBtn);
        celActions.appendChild(buttonGroup);
    }
}

function makeActionBtn(cssClasses, faIconClass, dataId) {
    const button = document.createElement('button');
    button.className = cssClasses;
    button.setAttribute('data-id', dataId);

    const icon = document.createElement('i');
    icon.className = `fas ${faIconClass}`;
    button.appendChild(icon);

    return button;
}