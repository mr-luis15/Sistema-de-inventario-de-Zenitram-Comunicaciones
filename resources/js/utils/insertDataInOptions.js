export function insertDataInOptions(select, data) {
    select.innerHTML = '';
    for (let key in data) {
        const option = document.createElement('option');
        option.value = data[key];
        option.innerText = key;
        select.appendChild(option);
    }
}