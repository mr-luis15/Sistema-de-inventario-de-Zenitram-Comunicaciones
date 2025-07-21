import { phoneFormated } from "../../utils/phoneFormated";


document.addEventListener('DOMContentLoaded', function () {

    const tdObject = document.getElementsByClassName('phone-td');

    console.log(tdObject[0].textContent.length);

    for (let i = 0; i < tdObject.length; i++) {
        tdObject[i].textContent = phoneFormated(tdObject[i]);
    }

    /*
    const variable = " Hola como estan ";
    console.log(variable.trim());

    const array = Array.from(variable.trim());
    console.log(array);
    */
})