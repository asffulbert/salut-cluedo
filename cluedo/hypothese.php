<?php
session_start();

$sqlite = new SQLite3('cluedo.db');

$piece_actuelle = isset($_POST['piece_actuelle']) ? $_POST['piece_actuelle'] : "Hall";
$url_retour = isset($_POST['url_retour']) ? $_POST['url_retour'] : "index.php";

// On peut pas faire 2 hypotheses de suite dans la meme piece
if (isset($_SESSION['derniere_piece_hypothese']) && $_SESSION['derniere_piece_hypothese'] == $piece_actuelle) {
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>Attention</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h1>Attention !</h1>
        <p>tu as deja fait une hypothese ici va dans une autre piece d abord !</p>
        <br>
        <p><a href="<?php echo htmlspecialchars($url_retour); ?>">Retourner dans la piece</a></p>
    </body>
    </html>
    <?php
    exit();
}

$_SESSION['derniere_piece_hypothese'] = $piece_actuelle;
$_SESSION['nb_hypotheses'] = isset($_SESSION['nb_hypotheses']) ? $_SESSION['nb_hypotheses'] + 1 : 1;

$hyp_perso = (int)$_POST['suspect'];
$hyp_arme = (int)$_POST['arme'];
$hyp_piece = (int)$_POST['piece'];

// Victoire : l hypothese est bonne
if ($hyp_perso == $_SESSION['secret_perso']['id_personnage'] &&
    $hyp_arme == $_SESSION['secret_arme']['id_arme'] &&
    $hyp_piece == $_SESSION['secret_piece']['id_piece']) {
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>Gagné !</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h1>felicitation vous avez finit le jeu</h1>
        <p>l'hypothèse est bonne ! Tu as resolu le crime !</p>
        <br>
        <p>Le coupable : <strong><?php echo $_SESSION['secret_perso']['nom_personnage']; ?></strong></p>
        <p>L'arme du crime : <strong><?php echo $_SESSION['secret_arme']['nom_arme']; ?></strong></p>
        <p>La piece du crime : <strong><?php echo $_SESSION['secret_piece']['nom_piece']; ?></strong></p>
        <p>Nombre de pieces visitees : <?php echo $_SESSION['nb_visites']; ?></p>
        <p>Nombre d'hypotheses : <?php echo $_SESSION['nb_hypotheses']; ?></p>
        <br>
        <p><a href="index.php?recommencer=1">Rejouer une partie</a></p>
        <p><a href="cluedo.html">Retour a l'accueil</a></p>
    </body>
    </html>
    <?php
    exit();
} else {
    // Hypothese fausse : on cherche un truc faux parmi les 3 choisis
    $faux = array();

    if ($hyp_perso != $_SESSION['secret_perso']['id_personnage']) {
        $r = $sqlite->query("SELECT nom_personnage FROM personnages WHERE id_personnage = " . $hyp_perso);
        $d = $r->fetchArray(SQLITE3_ASSOC);
        $faux[] = "le personnage " . $d['nom_personnage'] . " n'est pas le meurtrier";
    }
    if ($hyp_arme != $_SESSION['secret_arme']['id_arme']) {
        $r = $sqlite->query("SELECT nom_arme FROM armes WHERE id_arme = " . $hyp_arme);
        $d = $r->fetchArray(SQLITE3_ASSOC);
        $faux[] = "l'arme " . $d['nom_arme'] . " n'est pas l'arme du crime";
    }
    if ($hyp_piece != $_SESSION['secret_piece']['id_piece']) {
        $r = $sqlite->query("SELECT nom_piece FROM pieces WHERE id_piece = " . $hyp_piece);
        $d = $r->fetchArray(SQLITE3_ASSOC);
        $faux[] = "la piece " . $d['nom_piece'] . " n'est pas le lieu du crime";
    }

    $indice = $faux[array_rand($faux)];
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>Hypothese fausse</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h1>pas trouver ceci n'est pas de crime</h1>
        <p>Indice : <strong><?php echo $indice; ?> !</strong></p>
        <br>
        <p><a href="<?php echo htmlspecialchars($url_retour); ?>">Retourner dans la piece</a></p>
        <p><a href="index.php">Retourner dans le Hall</a></p>
    </body>
    </html>
    <?php
    exit();
}
?>