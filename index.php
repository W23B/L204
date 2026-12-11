<?php
// démarre ou reprend la session PHP pour accéder aux informations de l'utilisateur connecté 
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Accueil - Mini CVTIC</title>
</head>
<body>
    <h1>Bienvenue sur le Mini-CVTIC</h1>

    <!-- vérifie si l'utilisateur est bien connecté -->
    <?php if (isset($_SESSION['identifiant'], $_SESSION['role'])) : ?>
        <p>
            Connecté en tant que
            <!-- htmlspecialchars protège l'affichage contre l'injection de code HTML/JS -->
            <strong><?php echo htmlspecialchars($_SESSION['identifiant'], ENT_QUOTES, 'UTF-8'); ?></strong>
            (rôle : <?php echo htmlspecialchars($_SESSION['role'], ENT_QUOTES, 'UTF-8'); ?>).
        </p>

        <!-- menu principal accessible une fois connecté -->
        <ul>
            <li><a href="recherche.php">Rechercher un cours</a></li>

            <!-- lien réservé uniquement aux comptes ayant le rôle "administrateur" -->
            <?php if ($_SESSION['role'] === 'administrateur') : ?>
                <li><a href="ajouter.php">Ajouter un nouveau cours</a></li>
            <?php endif; ?>

            <!-- lien vers deconnexion.php pour fermer proprement la session -->
            <li><a href="deconnexion.php">Se déconnecter</a></li>
        </ul>
    <?php else : ?>
        <!-- si personne n'est connecté on propose uniquement la page de connexion -->
        <p>Vous n'êtes pas encore connecté.</p>
        <p><a href="connexion.php">Se connecter</a></p>
    <?php endif; ?>
</body>
</html>