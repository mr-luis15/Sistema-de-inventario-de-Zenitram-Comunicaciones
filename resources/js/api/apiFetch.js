
// console.log(import.meta.env.VITE_APP_URL);
// const url = 'http://zenitram.test';

const url = import.meta.env.VITE_APP_URL + '/';


export async function getResource(id, module)
{
    const response = await fetch(`${url}${module}/${id}`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    });

    const jsonResponse = await response.json();

    return {
        status: response.status,
        ...jsonResponse
    }
}




export async function modifyResource(data, id, module)
{
    const response = await fetch(`${url}${module}/${id}`,
        {
        method: 'PATCH',
        body: JSON.stringify(data),
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })

    const jsonResponse = await response.json();

    return {
        status: response.status,
        ...jsonResponse
    }
}






export async function getList(module)
{
    const response = await fetch(`${url}${module}/list`,
        {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    });

    const jsonResponse = await response.json();

    return {
        status: response.status,
        data: jsonResponse
    }

}





export async function deleteResource(id, module)
{

    const response = await fetch(`${url}${module}/${id}`,
        {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    });

    const jsonResponse = await response.json();

    return {
        status: response.status,
        ...jsonResponse
    }
}






export async function createResource(data, module, csrfToken)
{
    const response = await fetch(`${url}${module}`,
        {
        method: 'POST',
        body: JSON.stringify(data),
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })

    const jsonResponse = await response.json();

    return {
        status: response.status,
        ...jsonResponse
    }
}



export async function updateResource(data, id, module)
{
    const response = await fetch(`${url}${module}/${id}`,
        {
        method: 'PUT',
        body: JSON.stringify(data),
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })

    const jsonResponse = await response.json();

    return {
        status: response.status,
        ...jsonResponse
    }
}
