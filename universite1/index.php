<?php
// démarre ou reprend la session PHP pour accéder aux informations de l'utilisateur connecté
session_start();

$pageTitle = 'Accueil - Mini CVTIC';
require_once 'includes/header.php';
?>

<div class="page-header-box">
    <h2>Campus Virtuel TIC</h2>

    <?php if (isset($_SESSION['identifiant'], $_SESSION['role'])) : ?>
        <p>
            Connecté en tant que
            <strong><?php echo htmlspecialchars($_SESSION['identifiant'], ENT_QUOTES, 'UTF-8'); ?></strong>
            (rôle : <?php echo htmlspecialchars($_SESSION['role'], ENT_QUOTES, 'UTF-8'); ?>).
        </p>
    <?php else : ?>
        <p>Bienvenue sur le portail pédagogique LP1 MI et DEUST 1 — Université de Limoges.</p>
    <?php endif; ?>
</div>

<?php if (isset($_SESSION['identifiant'], $_SESSION['role'])) : ?>
    <div class="cvtic-block">
        <div class="quick-tiles-grid">
            <a href="recherche.php" class="quick-tile">
                <div class="quick-tile-icon">
                    <svg width="46" height="46" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-11.5l-4.2 4.2c-.39.39-.39 1.02 0 1.41.39.39 1.02.39 1.41 0l4.2-4.2c.39-.39.39-1.02 0-1.41-.39-.39-1.02-.39-1.41 0z"/>
                    </svg>
                </div>
                <span class="quick-tile-label">Rechercher un cours</span>
            </a>

            <?php if ($_SESSION['role'] === 'administrateur') : ?>
                <a href="ajouter.php" class="quick-tile">
                    <div class="quick-tile-icon">
                        <svg width="46" height="46" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 15l5-2.73v3.72z"/>
                        </svg>
                    </div>
                    <span class="quick-tile-label">Ajouter un nouveau cours</span>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="cvtic-block">
        <h3>Vue d'ensemble des cours</h3>
        <div class="ue-grid">
            <article class="ue-card">
                <div class="ue-banner">
                    <span class="ue-credits">6 crédits</span>
                    <div class="ue-code">UE 219</div>
                </div>
                <div class="ue-body">
                    <div>
                        <div class="ue-title"><a href="recherche.php">Web dynamique et bases de données</a></div>
                        <div class="ue-subtitle">LP1 MI &amp; DEUST 1</div>
                    </div>
                </div>
            </article>

            <article class="ue-card">
                <div class="ue-banner">
                    <span class="ue-credits">0 crédits</span>
                    <div class="ue-code">UE L101</div>
                </div>
                <div class="ue-body">
                    <div>
                        <div class="ue-title"><a href="recherche.php">UE L101 - Usages et impacts du numérique</a></div>
                        <div class="ue-subtitle">LP1 MI &amp; DEUST 1</div>
                    </div>
                </div>
            </article>

            <article class="ue-card">
                <div class="ue-banner">
                    <span class="ue-credits">0 crédits</span>
                    <div class="ue-code">UE L104</div>
                </div>
                <div class="ue-body">
                    <div>
                        <div class="ue-title"><a href="recherche.php">UE L104 - Introduction à la création de sites web</a></div>
                        <div class="ue-subtitle">LP1 MI &amp; DEUST 1</div>
                    </div>
                </div>
            </article>

            <article class="ue-card">
                <div class="ue-banner">
                    <span class="ue-credits">0 crédits</span>
                    <div class="ue-code">UE L113</div>
                </div>
                <div class="ue-body">
                    <div>
                        <div class="ue-title"><a href="recherche.php">UE L113 - Introduction aux bases de données</a></div>
                        <div class="ue-subtitle">LP1 MI &amp; DEUST 1</div>
                    </div>
                </div>
            </article>

            <article class="ue-card">
                <div class="ue-banner">
                    <span class="ue-credits">0 crédits</span>
                    <div class="ue-code">UE L201</div>
                </div>
                <div class="ue-body">
                    <div>
                        <div class="ue-title"><a href="recherche.php">UE L201 - Intégration web</a></div>
                        <div class="ue-subtitle">LP1 MI &amp; DEUST 1</div>
                    </div>
                </div>
            </article>

            <article class="ue-card">
                <div class="ue-banner">
                    <span class="ue-credits">0 crédits</span>
                    <div class="ue-code">PROMO 26</div>
                </div>
                <div class="ue-body">
                    <div>
                        <div class="ue-title"><a href="recherche.php">Espace de promotion LP1 MI et DEUST 1 - 2026-2027</a></div>
                        <div class="ue-subtitle">Espaces communs</div>
                    </div>
                </div>
            </article>
        </div>
    </div>
<?php else : ?>
    <div class="cvtic-block">
        <div class="quick-tiles-grid" style="margin-bottom: 0;">
            <a href="connexion.php" class="quick-tile">
                <div class="quick-tile-icon">
                    <svg width="46" height="46" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 15l5-2.73v3.72z"/>
                    </svg>
                </div>
                <span class="quick-tile-label">Se connecter au Campus Virtuel TIC</span>
            </a>
        </div>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>