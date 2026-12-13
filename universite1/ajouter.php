<?php
session_start();

$pageTitle = 'Ajouter un cours - Mini CVTIC';
$breadcrumb = 'Ajouter un nouveau cours';
require_once 'includes/header.php';
?>

<div class="page-header-box">
    <h2>Ajouter un nouveau cours</h2>
    <p>Formulaire réservé aux administrateurs pour enrichir le catalogue des UE.</p>
</div>

<div class="cvtic-block form-box-narrow">
    <h3>Nouvelle Unité d'Enseignement</h3>

    <form method="post" action="ajouter.php">
        <div class="form-group">
            <label for="code">Code du cours (20 caractères max.)</label>
            <input type="text" id="code" name="code" class="form-control" maxlength="20" placeholder="Ex : L202" required>
        </div>

        <div class="form-group">
            <label for="nom">Nom du cours</label>
            <input type="text" id="nom" name="nom" class="form-control" maxlength="255" placeholder="Ex : UE L202 - Développement serveur" required>
        </div>

        <div class="form-group">
            <label for="credits">Crédits</label>
            <input type="number" id="credits" name="credits" class="form-control" min="0" max="30" value="0" required>
        </div>

        <button type="submit" class="btn btn-primary">Ajouter le cours</button>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>