export async function getSupplier(id) {

    return fetch(`http://zenitram.test/suppliers/${id}`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
        .then(response => {
            return (!response.ok) ? null : response.json();
        })
        .then(data => {
            return data;
        })
}

export async function getSupplierList() {

    return fetch(`http://zenitram.test/suppliers/list`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
        .then(response => {
            return (!response.ok) ? null : response.json();
        })
        .then(data => {
            return data;
        })
}
/**
* Podemos validar en el navegador el codigo
* de la respuesta http y mostrar un mensaje
* personalizado
* */

export async function deleteSupplier(id) {

    const response = await fetch(`http://zenitram.test/suppliers/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    });

    return await response.json();
}



/**
 * Funcion para crear usuario
 */



export async function createSupplier(supplierData, csrfToken) {
    return fetch(`http://zenitram.test/suppliers`, {
        method: 'POST',
        body: JSON.stringify(supplierData),
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    }).then(response => {
        return response.json();
    })
        .then(data => {
            return data;
        });
}



export async function updateSupplier(userData, id) {
    return fetch(`http://zenitram.test/suppliers/${id}`, {
        method: 'PATCH',
        body: JSON.stringify(userData),
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    }).then(response => {
        return response.json();
    })
        .then(data => {
            return data;
        });
}
