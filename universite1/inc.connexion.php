<?php
// paramètres de connexion à la base de données locale sur MAMP
$serveur  = "localhost";
$database = "universite1";
$user     = "root";
$password = "root"; // mot de passe par défaut sous MAMP 

// try permet de détecter une erreur si la connexion à la base échoue
try {
    // création de la connexion PDO vers la base universite1
    $bdd = new PDO(
        'mysql:host=' . $serveur . ';dbname=' . $database . ';charset=utf8',
        $user,
        $password,
        array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
    );
// catch complète try pour permettre de détecter une erreur si la connexion à la base échoue
} catch (Exception $e) {
    // arrête l'exécution et affiche un message explicite en cas d'erreur
    die('Erreur de connexion à la base de données : ' . $e->getMessage());
}
?>