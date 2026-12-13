<?php
// démarrage de la session en tout début de fichier
session_start();

// protection par session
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
    // on vérifie la longueur maximale de 100 caractères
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

// --- Début de l'affichage avec ton design CVTIC ---
$pageTitle = 'Recherche de cours - Mini CVTIC';
$breadcrumb = 'Rechercher un cours';
require_once 'includes/header.php';
?>

<div class="page-header-box">
    <h2>Recherche de cours</h2>
    <p>Recherchez une Unité d'Enseignement par son code ou son intitulé.</p>
</div>

<?php if ($succes_suppr !== '') : ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($succes_suppr, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>

<div class="cvtic-block">
    <form method="get" action="recherche.php" class="search-bar-form">
        <input
            type="text"
            id="recherche"
            name="recherche"
            class="form-control"
            placeholder="Code ou nom du cours (ex : 219, L101, Web dynamique...)"
            value="<?php echo htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8'); ?>"
            maxlength="100"
        >
        <button type="submit" class="btn btn-primary">Rechercher</button>
        <?php if ($a_cherche) : ?>
            <a href="recherche.php" class="btn btn-secondary">Réinitialiser</a>
        <?php endif; ?>
    </form>
</div>

<?php if ($erreur !== '') : ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8'); ?></div>
<?php elseif ($a_cherche) : ?>
    <div class="cvtic-block">
        <h3>Résultats pour « <?php echo htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8'); ?> » (<?php echo count($cours); ?>)</h3>

        <?php if (count($cours) > 0) : ?>
            <div class="table-responsive">
                <table class="cvtic-table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Nom du cours</th>
                            <th>Crédits</th>
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'administrateur') : ?>
                                <th>Action</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cours as $ligne) : ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($ligne['code'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                <td><?php echo htmlspecialchars($ligne['nom'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($ligne['credits'], ENT_QUOTES, 'UTF-8'); ?> crédits</td>

                                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'administrateur') : ?>
                                    <td>
                                        <form method="post" action="recherche.php?recherche=<?php echo urlencode($recherche); ?>" style="display:inline;">
                                            <input type="hidden" name="id_cours" value="<?php echo (int)$ligne['id']; ?>">
                                            <button type="submit" class="btn btn-primary btn-sm">Supprimer</button>
                                        </form>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else : ?>
            <p>Aucun cours trouvé pour cette recherche.</p>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>