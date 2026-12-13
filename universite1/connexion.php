<?php
session_start();

$pageTitle = 'Connexion - Mini CVTIC';
$breadcrumb = 'Connexion';
require_once 'includes/header.php';
?>

<div class="login-wrapper">
    <div class="cvtic-block">
        <h3>Connexion — Mini-CVTIC</h3>

        <form method="post" action="connexion.php">
            <div class="form-group">
                <label for="identifiant">Identifiant</label>
                <input type="text" id="identifiant" name="identifiant" class="form-control" placeholder="Ex : isabelle02 ou lucas01" required>
            </div>

            <div class="form-group">
                <label for="motdepasse">Mot de passe</label>
                <input type="password" id="motdepasse" name="motdepasse" class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>