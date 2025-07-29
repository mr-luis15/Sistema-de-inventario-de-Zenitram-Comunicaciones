import { statusListener, phoneListener } from "../utils/Listeners.js";

document.addEventListener('DOMContentLoaded', function (e) {

    statusListener();
    phoneListener();
})


document.getElementById('modules-group').addEventListener('click', function (e) {
    const module = e.target.closest('.module');
    if (!module) return;

    const data = module.getAttribute('data-module');
    const route = `/${data}`;

    window.location.href = route;

});
