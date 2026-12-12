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
        if (empty($code) || empty($nom) || empty($credits)) {
            $erreur = "Veuillez remplir tous les champs (code, nom et crédits).";
        }
        // vérification des longueurs maximales (cohérentes avec VARCHAR(20) et VARCHAR(100))
        elseif (mb_strlen($code, 'UTF-8') > 20) {
            $erreur = "Le code du cours ne doit pas dépasser 20 caractères.";
        }
        elseif (mb_strlen($nom, 'UTF-8') > 100) {
            $erreur = "Le nom du cours ne doit pas dépasser 100 caractères.";
        }
        // vérification que les crédits sont un nombre entier positif
        elseif (!ctype_digit($credits) || (int)$credits <= 0) {
            $erreur = "Le nombre de crédits doit être un entier positif.";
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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Ajouter un cours - Mini CVTIC</title>
</head>
<body>
    <h1>Ajouter un cours</h1>

    <p><a href="recherche.php">Retour à la recherche de cours</a></p>

    <?php if ($erreur !== '') : ?>
        <p><?php echo htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <?php if ($succes !== '') : ?>
        <p><?php echo htmlspecialchars($succes, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form method="post" action="ajouter.php">
        <p>
            <label for="code">Code du cours :</label>
            <input type="text" id="code" name="code"
                   value="<?php echo htmlspecialchars($code, ENT_QUOTES, 'UTF-8'); ?>"
                   maxlength="20">
        </p>
        <p>
            <label for="nom">Nom du cours :</label>
            <input type="text" id="nom" name="nom"
                   value="<?php echo htmlspecialchars($nom, ENT_QUOTES, 'UTF-8'); ?>"
                   maxlength="100">
        </p>
        <p>
            <label for="credits">Crédits :</label>
            <input type="number" id="credits" name="credits" min="1"
                   value="<?php echo htmlspecialchars($credits, ENT_QUOTES, 'UTF-8'); ?>">
        </p>
        <p>
            <button type="submit">Ajouter le cours</button>
        </p>
    </form>
</body>
</html>
