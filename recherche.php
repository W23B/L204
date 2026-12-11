<?php
// démarrage de la session en tout début de fichier
session_start();


// protection par session à décommenter quand on voudras finaliser le projet
if (!isset($_SESSION['identifiant'])) {
    header('Location: connexion.php');
    exit();
}


// inclusion du fichier de connexion PDO 
include 'inc.connexion.php';

// variables pour gérer le formulaire, les messages et les résultats
$recherche    = '';
$erreur       = '';
$succes_suppr = '';
$cours        = array();
$a_cherche    = false;

// traitement de la suppression réservé uniquement au rôle administrateur
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_cours'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'administrateur') {
        $id_cours = trim($_POST['id_cours']);

        // Vérification que l'ID reçu est bien un entier positif
        if (ctype_digit($id_cours) && (int)$id_cours > 0) {
            $requete_suppr = $bdd->prepare('DELETE FROM cours WHERE id = ?');
            $requete_suppr->execute(array((int)$id_cours));
            $requete_suppr->closeCursor();

            $succes_suppr = "Le cours a bien été supprimé.";
        } else {
            $erreur = "Identifiant de cours invalide pour la suppression.";
        }
    } else {
        $erreur = "Action interdite : seul un administrateur peut supprimer un cours.";
    }
}

// traitement de la recherche en GET pour garder la recherche affichée après suppression
if (isset($_GET['recherche'])) {
    $a_cherche = true;

    // on enlève les espaces inutiles au début et à la fin
    $recherche = trim($_GET['recherche']);

    // on vérifie le champ vide après trim()
    if (empty($recherche)) {
        $erreur = "Veuillez saisir un mot-clé ou un code de cours avant de lancer la recherche.";
    }
    // on vérifie la longueur maximale de 100 caractères (dans ma base de données de teste c'était 100 caractères)
    elseif (mb_strlen($recherche, 'UTF-8') > 100) {
        $erreur = "Votre recherche est trop longue (100 caractères maximum).";
    }
    else {
        // requête préparée PDO avec paramètre nommé
        $requete = $bdd->prepare(
            'SELECT id, code, nom, credits
             FROM cours
             WHERE code LIKE :recherche OR nom LIKE :recherche
             ORDER BY code ASC'
        );

        $motif = '%' . $recherche . '%';

        $requete->execute(array(
            'recherche' => $motif
        ));

        $cours = $requete->fetchAll();
        $requete->closeCursor();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Recherche de cours - Mini CVTIC</title>
</head>
<body>
    <h1>Recherche de cours</h1>

    <p>
        <a href="index.php">Accueil</a>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'administrateur') : ?>
            | <a href="ajouter.php">Ajouter un nouveau cours</a>
        <?php endif; ?>
        <?php if (isset($_SESSION['identifiant'])) : ?>
            | <a href="deconnexion.php">Se déconnecter</a>
        <?php endif; ?>
    </p>

    <?php if ($succes_suppr !== '') : ?>
        <p><?php echo htmlspecialchars($succes_suppr, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <!-- formulaire de recherche -->
    <form method="get" action="recherche.php">
        <label for="recherche">Code ou nom du cours :</label>
        <input type="text" id="recherche" name="recherche" value="<?php echo htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8'); ?>" maxlength="100">
        <button type="submit">Rechercher</button>
    </form>

    <hr>

    <?php if ($erreur !== '') : ?>
        <p><?php echo htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php elseif ($a_cherche) : ?>
        <h2>Résultats pour « <?php echo htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8'); ?> »</h2>

        <?php if (count($cours) > 0) : ?>
            <ul>
                <?php foreach ($cours as $ligne) : ?>
                    <li>
                        <strong><?php echo htmlspecialchars($ligne['code'], ENT_QUOTES, 'UTF-8'); ?></strong>
                        — <?php echo htmlspecialchars($ligne['nom'], ENT_QUOTES, 'UTF-8'); ?>
                        (<?php echo htmlspecialchars($ligne['credits'], ENT_QUOTES, 'UTF-8'); ?> crédits)

                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'administrateur') : ?>
                            <!-- formulaire POST pour supprimer le cours en étant admin -->
                            <form method="post" action="recherche.php?recherche=<?php echo urlencode($recherche); ?>" style="display:inline;">
                                <input type="hidden" name="id_cours" value="<?php echo (int)$ligne['id']; ?>">
                                <button type="submit">Supprimer</button>
                            </form>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else : ?>
            <p>Aucun cours trouvé pour cette recherche.</p>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>