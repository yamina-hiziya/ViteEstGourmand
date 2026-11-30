// Contrôle de saisie dans le navigateur, avant l'envoi du formulaire d'inscription.
// Il prévient l'utilisateur tout de suite ; le serveur refait toujours les mêmes vérifications.
const motDePasse = document.getElementById('password');
const confirmation = document.getElementById('password_confirm');

// Même règle que User::verifierFormatMotDePasse() côté serveur
const regle = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).{10,}$/;

function verifierMotsDePasse() {
    // setCustomValidity('') : le champ est valide.
    // Avec un texte : le champ est invalide, le navigateur bloque l'envoi et affiche ce message.
    if (regle.test(motDePasse.value)) {
        motDePasse.setCustomValidity('');
    } else {
        motDePasse.setCustomValidity('10 caractères minimum, dont une majuscule, une minuscule, un chiffre et un caractère spécial.');
    }

    if (confirmation.value === motDePasse.value) {
        confirmation.setCustomValidity('');
    } else {
        confirmation.setCustomValidity('Les deux mots de passe ne sont pas identiques.');
    }
}

// La vérification est relancée à chaque frappe dans l'un des deux champs
motDePasse.addEventListener('input', verifierMotsDePasse);
confirmation.addEventListener('input', verifierMotsDePasse);