<?php
session_start();

$sqlite = new SQLite3('cluedo.db');

if (isset($_GET['recommencer'])) {
    unset($_SESSION['secret_perso']);
    unset($_SESSION['derniere_piece_hypothese']);
}

if (!isset($_SESSION['secret_perso'])) {
    $res = $sqlite->query("SELECT id_personnage, nom_personnage FROM personnages");
    $persos = array();
    while ($p = $res->fetchArray(SQLITE3_ASSOC)) {
        $persos[] = $p;
    }
    $_SESSION['secret_perso'] = $persos[array_rand($persos)];

    $res = $sqlite->query("SELECT id_arme, nom_arme FROM armes");
    $armes = array();
    while ($a = $res->fetchArray(SQLITE3_ASSOC)) {
        $armes[] = $a;
    }
    $_SESSION['secret_arme'] = $armes[array_rand($armes)];

    $res = $sqlite->query("SELECT id_piece, nom_piece FROM pieces");
    $pieces = array();
    while ($pi = $res->fetchArray(SQLITE3_ASSOC)) {
        $pieces[] = $pi;
    }
    $_SESSION['secret_piece'] = $pieces[array_rand($pieces)];

    $_SESSION['nb_visites'] = 1;
    $_SESSION['nb_hypotheses'] = 0;
    $_SESSION['derniere_piece_hypothese'] = "";
}

if (!isset($_SESSION['nb_visites'])) {
    $_SESSION['nb_visites'] = 1;
}
if (!isset($_SESSION['nb_hypotheses'])) {
    $_SESSION['nb_hypotheses'] = 0;
}
if (!isset($_SESSION['derniere_piece_hypothese'])) {
    $_SESSION['derniere_piece_hypothese'] = "";
}

if (isset($_GET['visite'])) {
    $_SESSION['nb_visites'] = $_SESSION['nb_visites'] + 1;
}

$_SESSION['piece_actuelle'] = "Hall";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Hall</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav>
        <a href="cluedo.html">Accueil</a> |
        <a href="index.php?recommencer=1">Recommencer</a>
    </nav>

    <h1>vous ete dans le hall</h1>

    <p>Nombre de pieces visitees : <?php echo $_SESSION['nb_visites']; ?> | Hypotheses : <?php echo $_SESSION['nb_hypotheses']; ?></p>

    <?php
    $arme = "chandelier";
    if (isset($_GET["arme"])) {
        $arme = $_GET["arme"];
    }

    if ($arme == "chandelier") {
        echo "<p>vous avez choisi le chandelier</p>";
    } elseif ($arme == "couteau") {
        echo "<p>vous avez choisi le couteau</p>";
    } elseif ($arme == "revolver") {
        echo "<p>vous avez choisi le pistolet</p>";
    } else {
        echo "<p>vous n'avez pas choisi d'arme</p>";
    }

    $arme2 = "cle anglaise";
    if (isset($_GET["arme2"])) {
        $arme2 = $_GET["arme2"];
    }
    if ($arme2 == "cle anglaise") {
        echo "<p>la cle anglaise est votre arme</p>";
    } else {
        echo "<p>vous n ' avez pas choisit d'arme</p>";
    }

    $arme3 = "bar de fer";
    if (isset($_GET["arme3"])) {
        $arme3 = $_GET["arme3"];
    }
    if ($arme3 == "bar de fer") {
        echo "<p>bar fer est pris </p>";
    } else {
        echo "<p>bar de fer est pas saisir</p>";
    }
    ?>

    <h2>Les portes pour aller ailleurs</h2>
    <p><a href="phpsalon.php?visite=1">Aller dans le salon</a></p>
    <p><a href="phpsalleamanger.php?visite=1">Aller dans la salle a manger</a></p>

    <h2>quel est ton hypothese</h2>
    <?php
    if ($_SESSION['derniere_piece_hypothese'] == "Hall") {
        echo "<p style='color:#ffeb3b;'>tu as deja fait une hypothese ici va dans une autre piece d abord !</p>";
    } else {
    ?>
    <form action="hypothese.php" method="post">
        <input type="hidden" name="piece_actuelle" value="Hall">
        <input type="hidden" name="url_retour" value="index.php">
        <p>Qui est le mechant ?</p>
        <select name="suspect">
            <option value="1">Mademoiselle Rose</option>
            <option value="2">Colonel Moutarde</option>
            <option value="3">Professeur Violet</option>
            <option value="4">Madame Leblanc</option>
            <option value="5">Monsieur Olive</option>
            <option value="6">Docteur Pervenche</option>
        </select>
        <p>Avec quelle arme ?</p>
        <select name="arme">
            <option value="1">Couteau</option>
            <option value="2">Revolver</option>
            <option value="3">Corde</option>
            <option value="4">Chandelle</option>
            <option value="5">Clé anglaise</option>
            <option value="6">Barre de fer</option>
        </select>
        <p>Dans quelle piece ?</p>
        <select name="piece">
            <option value="1">Salon</option>
            <option value="2">Cuisine</option>
            <option value="3">Bibliothèque</option>
            <option value="4">Bureau</option>
            <option value="5">Salle de billard</option>
            <option value="6" selected>Hall</option>
            <option value="7">Salle à manger</option>
            <option value="8">Véranda</option>
        </select>
        <br><br>
        <button type="submit" name="valider">tester l'hypothese</button>
    </form>
    <?php } ?>

    <p>bonne chance</p>

</body>
</html>