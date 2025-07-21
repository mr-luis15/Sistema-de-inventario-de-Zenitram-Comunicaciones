export async function getCategory(id) {

    return fetch(`http://zenitram.test/categories/${id}`, {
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

export async function deleteCategory(id) {

    const response = await fetch(`http://zenitram.test/categories/${id}`, {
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



export async function createCategory(supplierData, csrfToken) {
    return fetch(`http://zenitram.test/categories`, {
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



export async function updateCategory(userData, id) {
    return fetch(`http://zenitram.test/categories/${id}`, {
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