let form = document.querySelector('form');

form.addEventListener('submit', function(event) {
    event.preventDefault();

    let errorContainer = document.querySelector('.message-error');
    let errorList = document.querySelector('.message-error ul');
    let succesContainer = document.querySelector('.message-succes');
    let email = document.querySelector('#email');
    let pseudo = document.querySelector('#pseudo');
    let password = document.querySelector('#password');
    let passwordRepeat = document.querySelector('#password2');

    //evite les répititions de message d'erreurs
    errorList.innerText = "";
    errorContainer.classList.remove('visible');
    // Validation Email
    if (email.value == "") {
        errorContainer.classList.add('visible');
        email.classList.remove('succes');
        let err = document.createElement('li');
        err.innerText = "Saisissez un email";
        errorList.appendChild(err);
    } else {
        email.classList.add('succes');
    }

    // Validation Pseudo
    if (pseudo.value.length < 6) {
        errorContainer.classList.add('visible');
        pseudo.classList.remove('succes');
        let err = document.createElement('li');
        err.innerText = "Le champ pseudo doit contenir au moins 6 caractères";
        //ajout container
        errorList.appendChild(err);
    } else {
        pseudo.classList.add('succes');
    }

    // Validation mdp
    let passCheck = new RegExp("^(?=.*[A-Z])(?=.*\\d)(?=.*[^A-Za-z0-9]).{6,}$");
    if (password.value.length < 6 || passCheck.test(password.value) == false) {
        errorContainer.classList.add('visible');
        password.classList.remove('succes');
        let err = document.createElement('li');
        err.innerText = "Le mot de passe doit contenir au moins 6 caractères, 1 majuscule, 1 caractère spécial et 1 chiffre.";
        //ajout container
        errorList.appendChild(err);
    } else {
        password.classList.add('succes');
    }

    // Validation du mdp
    if (passwordRepeat.value === password.value && password.value !== "") {
        passwordRepeat.classList.add('succes');
    } else {
        errorContainer.classList.add('visible');
        passwordRepeat.classList.remove('succes');

        let err = document.createElement('li');
        err.innerText = "Le mot de passe est différent";
        //ajout container
        errorList.appendChild(err);
    }

    // Vérification finale
    if (
        pseudo.classList.contains('succes') &&
        email.classList.contains('succes') &&
        password.classList.contains('succes') &&
        passwordRepeat.classList.contains('succes')
    ) {
        succesContainer.classList.add('visible');
    }
    setTimeout(() => {
            form.submit(); 
        }, 1000);
});