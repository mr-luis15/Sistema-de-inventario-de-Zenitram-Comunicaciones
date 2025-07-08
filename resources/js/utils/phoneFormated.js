export function phoneFormated(phone) {

    const array = phone.textContent.split('');
    let phoneFormated = "";

    for (let i = 0; i < array.length; i++) {
        if (i != 3 && i != 6) {
            phoneFormated += array[i];
        } else {
            phoneFormated += ` ${array[i]}`;
        }
    }

    return phoneFormated;
}