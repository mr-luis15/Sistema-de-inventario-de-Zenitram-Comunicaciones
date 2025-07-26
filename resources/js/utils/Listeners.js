import { phoneFormated } from "./phoneFormated.js"
import { showSpanStatus } from "./showStatusSpan.js";



export function phoneListener() {

    // Listener para dar formaato a los telefonos de los usuarios
    const phoneTd = document.querySelectorAll('.phone-td');

    phoneTd.forEach(td => {
        td.innerText = phoneFormated(td);
    })
}

export function statusListener() {
    
    // Listener para marcar loss status de los usuarios 
    const statusSpan = document.querySelectorAll('.status-badge');

    statusSpan.forEach(span => {
        const textStatus = span.textContent.trim();
        showSpanStatus(textStatus, span);
    });
}




export function tagElement() {
    const tagElement = document.getElementById('tag-element-none');
    const table = document.querySelector('table thead tr');
    if (tagElement) {
        tagElement.colSpan = table.children.length;
    }
}