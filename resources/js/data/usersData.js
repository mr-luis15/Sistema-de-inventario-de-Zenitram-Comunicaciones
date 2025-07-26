export const roleUsers = {
    "Administrador": "Administrador",
    "Colaborador": "Colaborador",
    "Cliente": "Cliente"
}

export const statusUsers = {
    "Activo": "Activo",
    "No activo": "No activo",
}

export const userFields = {
    name: document.getElementById('name-user'),
    email: document.getElementById('email-user'),
    phone: document.getElementById('phone-user'),
    role: document.getElementById('role-user'),
    prefix: document.getElementById('prefix-user'),
    status: document.getElementById('status-user')
};


export const userFieldsModal = {
    name: document.getElementById('name-modal'),
    email: document.getElementById('email-modal'),
    phone: document.getElementById('phone-modal'),
    role: document.getElementById('role-modal'),
    prefix: document.getElementById('prefix-modal'),
    status: document.getElementById('status-modal'),
    id: document.getElementById('id-modal')
};