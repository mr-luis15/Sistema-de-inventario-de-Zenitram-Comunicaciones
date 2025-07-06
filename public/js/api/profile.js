function sendPassword() {

    const currentPassword = document.getElementById('current_password').value;
    const newPassword = document.getElementById('new_password').value;
    const newPasswordConfirmation = document.getElementById('new_password_confirmation').value;

    const logoutForm = document.getElementById('logout-form');


    fetch('http://zenitram.test/profile', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            current_password: currentPassword,
            new_password: newPassword,
            new_password_confirmation: newPasswordConfirmation

        })
    })
        .then(async response => {
            if (!response.ok) {
                const errorsData = await response.json();
                //console.log(errorsData);
                
                throw new Error(errorsData);
            }
            return response.json();
        })
        .then(data => {
            console.log(data);
            logoutForm.submit();
        })
}