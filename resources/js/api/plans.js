
export async function getPlans() {
    return fetch(`http://zenitram.test/plans/list`, {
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





export async function getPlan(id) {

    return fetch(`http://zenitram.test/plans/${id}`, {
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

export async function deletePlan(id) {

    const response = await fetch(`http://zenitram.test/plans/${id}`, {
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



export async function createPlan(supplierData, csrfToken) {
    return fetch(`http://zenitram.test/plans`, {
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



export async function updatePlan(data, id) {
    return fetch(`http://zenitram.test/plans/${id}`, {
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
