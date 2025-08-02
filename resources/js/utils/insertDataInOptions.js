export function insertDataInOptions(select, data, modulo) {

    select.innerHTML = '';

    const selectedOption = document.createElement('option');
    selectedOption.value = 'none';
    selectedOption.textContent = 'Escoger ' + modulo;
    select.appendChild(selectedOption);

    for (let key in data) {
        const option = document.createElement('option');
        option.value = data[key];
        option.textContent = key;
        select.appendChild(option);
    }

    select.value = selectedOption.value;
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
