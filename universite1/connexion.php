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
            // (adapté : la table s'appelle enseignants et la colonne motdepasse, on la renomme
            // en mot_de_passe avec AS pour que le reste du code ne change pas)
            $requete = $bdd->prepare(
                'SELECT id, identifiant, motdepasse AS mot_de_passe, role
                 FROM enseignants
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

// --- partie affichage : on reprend le design de Wassim (header/footer + classes CSS) ---
$pageTitle = 'Connexion - Mini CVTIC';
$breadcrumb = 'Connexion';
require_once 'includes/header.php';
?>

<div class="login-wrapper">
    <div class="cvtic-block">
        <h3>Connexion — Mini-CVTIC</h3>

        <?php if ($erreur !== '') : ?>
            <!-- htmlspecialchars protège l'affichage contre les balises HTML/JS -->
            <div class="alert alert-danger"><?php echo htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <form method="post" action="connexion.php">
            <div class="form-group">
                <label for="identifiant">Identifiant</label>
                <input type="text" id="identifiant" name="identifiant" class="form-control" placeholder="Ex : isabelle02 ou lucas01"
                       value="<?php echo htmlspecialchars($identifiant, ENT_QUOTES, 'UTF-8'); ?>"
                       maxlength="100" required>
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
