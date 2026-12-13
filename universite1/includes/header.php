<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = $pageTitle ?? 'Mini-CVTIC';
$currentPage = basename($_SERVER['PHP_SELF']);
$estConnecte = isset($_SESSION['identifiant'], $_SESSION['role']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="assets/css/cvtic.css">
</head>
<body>

<header class="cvtic-navbar">
    <div class="container navbar-inner">
        <div class="navbar-left">
            <a href="index.php" class="cvtic-logo" aria-label="Accueil CVTIC">
                <svg width="76" height="34" viewBox="0 0 130 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M40 12C26 9 11 20 11 35C11 46 21 50 32 45C42 40 49 27 52 17L47 44C46 47 49 48 52 45L64 31M69 11L63 42C62 46 65 48 70 46L76 42M58 24H75M83 28L80 43C79 46 82 47 86 45M86 17C86 18.5 84.8 19.5 83.5 19.5C82.2 19.5 81 18.5 81 17C81 15.5 82.2 14.5 83.5 14.5C84.8 14.5 86 15.5 86 17ZM112 29C108 25 100 26 96 32C92 38 94 45 101 46C106 47 111 44 115 40" stroke="#FFFFFF" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>

            <nav>
                <ul class="nav-list">
                    <li><a href="index.php" class="<?php echo $currentPage === 'index.php' ? 'active' : ''; ?>">Tableau de bord</a></li>

                    <?php if ($estConnecte) : ?>
                        <li><a href="recherche.php" class="<?php echo $currentPage === 'recherche.php' ? 'active' : ''; ?>">Mes cours (Recherche)</a></li>

                        <?php if ($_SESSION['role'] === 'administrateur') : ?>
                            <li><a href="ajouter.php" class="<?php echo $currentPage === 'ajouter.php' ? 'active' : ''; ?>">Ajouter un cours</a></li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>

        <div class="user-status">
            <?php if ($estConnecte) : ?>
                <div class="user-chip">
                    <span><?php echo htmlspecialchars($_SESSION['identifiant'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <span class="role-badge role-<?php echo htmlspecialchars($_SESSION['role'], ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars($_SESSION['role'], ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                </div>
                <a href="deconnexion.php" class="btn-nav-white">Déconnexion</a>
            <?php else : ?>
                <a href="connexion.php" class="btn-nav-white">Se connecter</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="main-content">
    <div class="container">