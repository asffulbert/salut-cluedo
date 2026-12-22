<?php
session_start();

$sqlite = new SQLite3('cluedo.db');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

$id_piece_actuelle = filter_input(INPUT_POST, 'id_piece_actuelle', FILTER_VALIDATE_INT);
$url_retour = filter_input(INPUT_POST, 'url_retour', FILTER_SANITIZE_URL);

if (!$id_piece_actuelle) {
    $id_piece_actuelle = isset($_SESSION['id_piece_actuelle']) ? (int)$_SESSION['id_piece_actuelle'] : 6;
}
if (!$url_retour || !preg_match('#^piece\.php\?id=[1-8]$#', $url_retour)) {
    $url_retour = 'piece.php?id=' . $id_piece_actuelle;
}

if (isset($_SESSION['derniere_piece_hypothese']) && (int)$_SESSION['derniere_piece_hypothese'] === (int)$id_piece_actuelle) {
    header('Location: ' . $url_retour);
    exit();
}

$_SESSION['derniere_piece_hypothese'] = (int)$id_piece_actuelle;
$_SESSION['nb_hypotheses'] = isset($_SESSION['nb_hypotheses']) ? (int)$_SESSION['nb_hypotheses'] + 1 : 1;

$hyp_perso = filter_input(INPUT_POST, 'suspect', FILTER_VALIDATE_INT);
$hyp_arme = filter_input(INPUT_POST, 'arme', FILTER_VALIDATE_INT);
$hyp_piece = filter_input(INPUT_POST, 'piece', FILTER_VALIDATE_INT);

if (!$hyp_perso || !$hyp_arme || !$hyp_piece ||
    !isset($_SESSION['secret_perso'], $_SESSION['secret_arme'], $_SESSION['secret_piece'])) {
    header('Location: ' . $url_retour);
    exit();
}

$gagne = $hyp_perso === (int)$_SESSION['secret_perso']['id_personnage']
      && $hyp_arme === (int)$_SESSION['secret_arme']['id_arme']
      && $hyp_piece === (int)$_SESSION['secret_piece']['id_piece'];

function e2($texte) {
    return htmlspecialchars((string)$texte, ENT_QUOTES, 'UTF-8');
}

if ($gagne):
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Gagné !</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Félicitations, vous avez résolu le crime !</h1>
    <p>Le coupable : <strong><?php echo e2($_SESSION['secret_perso']['nom_personnage']); ?></strong></p>
    <p>L'arme : <strong><?php echo e2($_SESSION['secret_arme']['nom_arme']); ?></strong></p>
    <p>La pièce : <strong><?php echo e2($_SESSION['secret_piece']['nom_piece']); ?></strong></p>
    <p>Hypothèses formulées : <?php echo (int)$_SESSION['nb_hypotheses']; ?></p>
    <p><a href="index.php?recommencer=1">Rejouer</a></p>
    <p><a href="cluedo.html">Accueil</a></p>
</body>
</html>
<?php
else:
    $indices = array();
    if ($hyp_perso !== (int)$_SESSION['secret_perso']['id_personnage']) {
        $requete = $sqlite->prepare('SELECT nom_personnage FROM personnages WHERE id_personnage = :id');
        $requete->bindValue(':id', $hyp_perso, SQLITE3_INTEGER);
        $donnee = $requete->execute()->fetchArray(SQLITE3_ASSOC);
        $indices[] = 'Le personnage ' . $donnee['nom_personnage'] . " n'est pas le coupable.";
    }
    if ($hyp_arme !== (int)$_SESSION['secret_arme']['id_arme']) {
        $requete = $sqlite->prepare('SELECT nom_arme FROM armes WHERE id_arme = :id');
        $requete->bindValue(':id', $hyp_arme, SQLITE3_INTEGER);
        $donnee = $requete->execute()->fetchArray(SQLITE3_ASSOC);
        $indices[] = 'L\'arme ' . $donnee['nom_arme'] . " n'est pas l'arme du crime.";
    }
    if ($hyp_piece !== (int)$_SESSION['secret_piece']['id_piece']) {
        $requete = $sqlite->prepare('SELECT nom_piece FROM pieces WHERE id_piece = :id');
        $requete->bindValue(':id', $hyp_piece, SQLITE3_INTEGER);
        $donnee = $requete->execute()->fetchArray(SQLITE3_ASSOC);
        $indices[] = 'La pièce ' . $donnee['nom_piece'] . " n'est pas le lieu du crime.";
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Hypothèse fausse</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Votre hypothèse est fausse</h1>
    <p><strong><?php echo e2($indices[array_rand($indices)]); ?></strong></p>
    <p><a href="<?php echo e2($url_retour); ?>">Retourner dans la pièce</a></p>
</body>
</html>
<?php
endif;
$sqlite->close();
?>
