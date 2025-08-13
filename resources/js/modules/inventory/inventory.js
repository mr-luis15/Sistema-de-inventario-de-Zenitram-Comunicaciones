import {statusListener} from "../../utils/Listeners";



document.addEventListener('DOMContentLoaded', function () {
    statusListener();
});




const clearSearchBtn = document.getElementById('clear-search');

clearSearchBtn.addEventListener('click', function () {
    window.location.href = '/inventory';
});

