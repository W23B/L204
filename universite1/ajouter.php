<?php
// on démarre la session en tout début de page
session_start();

// vérification d'accès : il faut être connecté et avoir le rôle "administrateur"
if (!isset($_SESSION['identifiant']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'administrateur') {
    // Si ce n'est pas un administrateur connecté, on bloque l'accès
    die("Accès réservé aux administrateurs.");
}

// connexion à la base de données ($bdd)
include 'inc.connexion.php';

$code = '';
$nom = '';
$credits = '';
$erreur = '';
$succes = '';

// traitement uniquement lorsque le formulaire est soumis en POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // vérification de la présence des champs du formulaire
    if (isset($_POST['code'], $_POST['nom'], $_POST['credits'])) {

        // nettoyage des espaces inutiles au début et à la fin
        $code = trim($_POST['code']);
        $nom = trim($_POST['nom']);
        $credits = trim($_POST['credits']);

        // vérification que tous les champs sont remplis
        if ($code === '' || $nom === '' || $credits === '') {
            $erreur = "Veuillez remplir tous les champs (code, nom et crédits).";
        }
        // vérification des longueurs maximales (cohérentes avec VARCHAR(20) et VARCHAR(255))
        elseif (mb_strlen($code, 'UTF-8') > 20) {
            $erreur = "Le code du cours ne doit pas dépasser 20 caractères.";
        }
        elseif (mb_strlen($nom, 'UTF-8') > 255) {
            $erreur = "Le nom du cours ne doit pas dépasser 255 caractères.";
        }
        // vérification que les crédits sont un nombre entier positif ou nul (0 autorisé)
        elseif (!ctype_digit($credits)) {
            $erreur = "Le nombre de crédits doit être un entier positif ou nul.";
        }
        else {
            // requête préparée PDO pour insérer un nouveau cours dans la table cours
            $requete = $bdd->prepare(
                'INSERT INTO cours (code, nom, credits)
                 VALUES (?, ?, ?)'
            );

            // exécution avec les valeurs vérifiées
            $requete->execute(array(
                $code,
                $nom,
                (int)$credits
            ));

            // fermeture du curseur
            $requete->closeCursor();

            $succes = "Le cours a bien été ajouté.";

            // on vide les champs après un ajout réussi
            $code = '';
            $nom = '';
            $credits = '';
        }
    } else {
        $erreur = "Formulaire incomplet.";
    }
}

// --- partie affichage : on reprend le design de Wassim (header/footer + classes CSS) ---
$pageTitle = 'Ajouter un cours - Mini CVTIC';
$breadcrumb = 'Ajouter un nouveau cours';
require_once 'includes/header.php';
?>

<div class="page-header-box">
    <h2>Ajouter un nouveau cours</h2>
    <p>Formulaire réservé aux administrateurs pour enrichir le catalogue des UE.</p>
</div>

<?php if ($erreur !== '') : ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>

<?php if ($succes !== '') : ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($succes, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>

<div class="cvtic-block form-box-narrow">
    <h3>Nouvelle Unité d'Enseignement</h3>

    <form method="post" action="ajouter.php">
        <div class="form-group">
            <label for="code">Code du cours (20 caractères max.)</label>
            <input type="text" id="code" name="code" class="form-control" maxlength="20" placeholder="Ex : L202"
                   value="<?php echo htmlspecialchars($code, ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="form-group">
            <label for="nom">Nom du cours</label>
            <input type="text" id="nom" name="nom" class="form-control" maxlength="255" placeholder="Ex : UE L202 - Développement serveur"
                   value="<?php echo htmlspecialchars($nom, ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="form-group">
            <label for="credits">Crédits</label>
            <input type="number" id="credits" name="credits" class="form-control" min="0" max="30"
                   value="<?php echo htmlspecialchars($credits !== '' ? $credits : '0', ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Ajouter le cours</button>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
