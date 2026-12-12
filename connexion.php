<?php
// on démarre la session tout en haut du fichier pour pouvoir utiliser $_SESSION
session_start();

// on inclut le fichier de connexion à la base de données ($bdd)
include 'inc.connexion.php';

// variables pour garder l'identifiant saisi et afficher un message d'erreur si besoin
$identifiant = '';
$erreur = '';

// on vérifie que le formulaire a bien été envoyé en POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // on vérifie que les deux champs existent bien dans $_POST
    if (isset($_POST['identifiant'], $_POST['motdepasse'])) {

        // on enlève les espaces autour de l'identifiant
        $identifiant = trim($_POST['identifiant']);
        $motdepasse = $_POST['motdepasse'];

        // on vérifie que les champs ne sont pas vides
        if (empty($identifiant) || empty($motdepasse)) {
            $erreur = "Veuillez saisir votre identifiant et votre mot de passe.";
        }
        // on vérifie une longueur maximum pour l'identifiant
        elseif (mb_strlen($identifiant, 'UTF-8') > 100) {
            $erreur = "L'identifiant est trop long.";
        }
        else {
            // requête préparée PDO pour récupérer l'utilisateur selon son identifiant
            // (à adapter selon le nom exact de la table et des colonnes du groupe)
            $requete = $bdd->prepare(
                'SELECT id, identifiant, mot_de_passe, role
                 FROM utilisateurs
                 WHERE identifiant = ?'
            );

            // on exécute la requête en passant l'identifiant
            $requete->execute(array($identifiant));

            // on récupère la ligne trouvée (ou false si aucun compte ne correspond)
            $utilisateur = $requete->fetch();

            // on ferme le curseur comme vu dans les exemples du cours
            $requete->closeCursor();

            // on vérifie que l'utilisateur existe et que le mot de passe correspond au hash en BDD
            if ($utilisateur && password_verify($motdepasse, $utilisateur['mot_de_passe'])) {

                // on enregistre les informations utiles dans la session
                $_SESSION['identifiant'] = $utilisateur['identifiant'];
                $_SESSION['role'] = $utilisateur['role'];

                // redirection vers la page de recherche
                header('Location: recherche.php');
                exit();
            } else {
                $erreur = "Identifiant ou mot de passe incorrect.";
            }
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
    <title>Connexion - Mini CVTIC</title>
</head>
<body>
    <h1>Connexion</h1>

    <?php if ($erreur !== '') : ?>
        <!-- htmlspecialchars protège l'affichage contre les balises HTML/JS -->
        <p><?php echo htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form method="post" action="connexion.php">
        <p>
            <label for="identifiant">Identifiant :</label>
            <input type="text" id="identifiant" name="identifiant"
                   value="<?php echo htmlspecialchars($identifiant, ENT_QUOTES, 'UTF-8'); ?>"
                   maxlength="100">
        </p>
        <p>
            <label for="motdepasse">Mot de passe :</label>
            <input type="password" id="motdepasse" name="motdepasse">
        </p>
        <p>
            <button type="submit">Se connecter</button>
        </p>
    </form>
</body>
</html>