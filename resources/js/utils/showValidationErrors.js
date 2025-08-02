export function showValidationErrors(errors)
{
    const errorBox = document.getElementById('form-errors');
    const errorList = document.getElementById('form-errors-list');


    errorList.innerHTML = '';

    for (const field in errors) {
        errors[field].forEach(error =>
        {

            const li = document.createElement('li');
            const hr = document.createElement('hr');

            li.textContent = error;
            errorList.appendChild(li);
            errorList.appendChild(hr);
        });
    }

    // Mostrar el errorBox con fade
    errorBox.style.display = 'block';
    void errorBox.offsetWidth;
    errorBox.classList.add('show');


    setTimeout(() => {
        closeErrorBox();
    }, 3000);
}

export function closeErrorBox()
{
    const errorBox = document.getElementById('form-errors');
    errorBox.classList.remove('show');

    // Esperar a que termine la transición (0.3s) antes de ocultar el div
    setTimeout(() => {
        if (!errorBox.classList.contains('show')) {
            errorBox.style.display = 'none';
        }
    }, 300);
}

window.closeErrorBox = closeErrorBox;
