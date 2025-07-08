export function showValidationErrors(errors) {
    const errorBox = document.getElementById('form-errors');
    const errorList = document.getElementById('form-errors-list');

    errorList.innerHTML = '';

    for (const field in errors) {
        errors[field].forEach(error => {
            const li = document.createElement('li');
            li.textContent = error;
            errorList.appendChild(li);
        });
    }

    // Mostrar el errorBox con fade
    errorBox.style.display = 'block';  // Primero mostrar para que la animación funcione
    void errorBox.offsetWidth;          // Forzar reflow para activar la animación
    errorBox.classList.add('show');

    // Cerrar automáticamente después de 3 segundos con fade out
    setTimeout(() => {
        closeErrorBox();
    }, 3000);
}

export function closeErrorBox() {
    const errorBox = document.getElementById('form-errors');
    errorBox.classList.remove('show'); // Empieza fade out

    // Esperar a que termine la transición (0.3s) antes de ocultar el div
    setTimeout(() => {
        if (!errorBox.classList.contains('show')) {
            errorBox.style.display = 'none';
        }
    }, 300);
}

window.closeErrorBox = closeErrorBox;
