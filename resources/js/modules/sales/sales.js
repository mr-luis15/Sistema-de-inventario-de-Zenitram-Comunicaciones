import {statusListener} from "../../utils/Listeners.js"



const clearSearchBtn = document.getElementById('clear-search');

clearSearchBtn.addEventListener('click', function () {
   window.location.href = '/sales';
});


document.addEventListener('DOMContentLoaded', function () {
   statusListener();
});

