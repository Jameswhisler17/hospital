<?php
/**
 * config.php
 * Fichier de configuration de la connexion à la base de données MySQL
 */

// 1. Paramètres de connexion
$host     = "localhost";   // Adresse du serveur MySQL
$username = "root";        // Nom d'utilisateur MySQL (par défaut sous WAMP)
$password = "";            // Mot de passe MySQL (vide par défaut sous WAMP)
$database = "hmisphp";     // Nom de la base de données à utiliser

// 2. Création de l'objet mysqli
$mysqli = new mysqli($host, $username, $password, $database);

// 3. Gestion des erreurs de connexion
if ($mysqli->connect_error) {
    // Affiche un message d’erreur et arrête le script
    die(
        "Échec de la connexion à la base de données (" 
        . $mysqli->connect_errno 
        . ") : " 
        . $mysqli->connect_error
    );
}

// 4. (Optionnel) Charset UTF‑8 pour éviter les problèmes d’encodage
if (! $mysqli->set_charset("utf8mb4")) {
    // Warning si le réglage du charset échoue, mais on continue
    trigger_error(
        "Erreur lors du chargement du jeu de caractères utf8mb4 : "
        . $mysqli->error,
        E_USER_WARNING
    );
}

// Vous pouvez maintenant utiliser $mysqli dans le reste de vos scripts
