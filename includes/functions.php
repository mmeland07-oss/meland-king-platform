<?php
// includes/functions.php

/**
 * Sécurise les données entrantes
 */
function secure($data)
{
    return htmlspecialchars(stripslashes(trim($data)));
}

/**
 * Vérifie si l'utilisateur est connecté
 */
function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

/**
 * Redirige si non connecté
 */
function require_login()
{
    if (!is_logged_in()) {
        header("Location: connexion.php");
        exit();
    }
}

?>