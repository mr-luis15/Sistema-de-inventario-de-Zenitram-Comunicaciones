export function insertDataInOptions(select, data) {
    select.innerHTML = '';
    for (let key in data) {
        const option = document.createElement('option');
        option.value = data[key];
        option.innerText = key;
        select.appendChild(option);
    }
}




export function insertDataInOptionsArray(select, data, option_value) {

    // Limpia todas las opciones
    select.innerHTML = '';

    // Siempre crea la opción por defecto
    const defaultOption = document.createElement('option');
    defaultOption.className = 'option-default';
    defaultOption.value = 'none';
    defaultOption.innerText = 'Escoger ' + option_value;
    select.appendChild(defaultOption);

    for (let item of data) {
        const option = document.createElement('option');
        option.value = item.id;
        option.innerText = item.name;
        select.appendChild(option);
    }
}
