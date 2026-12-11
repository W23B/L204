<?php
// on récupère la session en cours
session_start();

// on vide toutes les variables enregistrées dans $_SESSION
$_SESSION = array();

// on détruit complètement la session côté serveur
session_destroy();

// on redirige vers la page d'accueil
header('Location: index.php');
exit();
?>