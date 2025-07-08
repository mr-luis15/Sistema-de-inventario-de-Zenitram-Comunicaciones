
/**
 * Token csrf
 */


/**
 * FUNCION PARA OBTENER USUARIO Y REUTILIZARLA EN EL MODAL DE ACTALIZAR USUARIO
 */


export async function getUser(id) {

    return fetch(`http://zenitram.test/users/${id}`, {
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

export async function deleteUser(id) {

    const response = await fetch(`http://zenitram.test/users/${id}`, {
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



export async function createUser(userData, csrfToken) {
    return fetch(`http://zenitram.test/users`, {
        method: 'POST',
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



export async function updateUser(userData, id) {
    return fetch(`http://zenitram.test/users/${id}`, {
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