<?php
function connexion() {
    $motDePasse = "admin123";   // mot de passe en dur
    $inutilise = 42;            // variable inutilisée
    return $motDePasse;
}

function traiter($x) {
    if ($x > 0) {
        if ($x > 10) {
            if ($x > 100) {   // imbrication excessive
                return "grand";
            }
        }
    }
    echo $_GET['nom'];        // risque XSS
}