export async function getProducts() {

    return fetch(`http://zenitram.test/products/list`, {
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


export async function getProduct(id) {

    return fetch(`http://zenitram.test/products/${id}`, {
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

export async function deleteProduct(id) {

    const response = await fetch(`http://zenitram.test/products/${id}`, {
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



export async function createProduct(supplierData, csrfToken) {
    return fetch(`http://zenitram.test/products`, {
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



export async function updateProduct(data, id) {
    return fetch(`http://zenitram.test/products/${id}`, {
        method: 'PATCH',
        body: JSON.stringify(data),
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
