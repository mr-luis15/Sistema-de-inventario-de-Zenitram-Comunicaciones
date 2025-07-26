import { phoneFormated } from "../utils/phoneFormated";


document.addEventListener('DOMContentLoaded', function (e) {

    const tdObject = document.getElementsByClassName('phone-td');

    for (let i = 0; i < tdObject.length; i++) {
        tdObject[i].textContent = phoneFormated(tdObject[i]);
    }
})


document.getElementById('modules-group').addEventListener('click', function (e) {
    const module = e.target.closest('.module');
    if (!module) return;

    const data = module.getAttribute('data-module');
    const route = `/${data}/view`;

    window.location.href = route;

});
