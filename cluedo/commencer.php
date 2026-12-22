<?php
session_start();

$sqlite = new SQLite3('cluedo.db');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_perso'])) {
    $id_choisi = filter_input(INPUT_POST, 'id_perso', FILTER_VALIDATE_INT);
    $requete = $sqlite->prepare('SELECT id_personnage, nom_personnage, couleur FROM personnages WHERE id_personnage = :id');
    $requete->bindValue(':id', $id_choisi, SQLITE3_INTEGER);
    $joueur = $requete->execute()->fetchArray(SQLITE3_ASSOC);

    if ($joueur) {
        $_SESSION['joueur_perso'] = $joueur['nom_personnage'];
        $_SESSION['joueur_couleur'] = $joueur['couleur'];

        $personnages = array();
        $result = $sqlite->query('SELECT id_personnage, nom_personnage FROM personnages');
        while ($ligne = $result->fetchArray(SQLITE3_ASSOC)) $personnages[] = $ligne;
        $_SESSION['secret_perso'] = $personnages[array_rand($personnages)];

        $armes = array();
        $result = $sqlite->query('SELECT id_arme, nom_arme FROM armes');
        while ($ligne = $result->fetchArray(SQLITE3_ASSOC)) $armes[] = $ligne;
        $_SESSION['secret_arme'] = $armes[array_rand($armes)];

        $pieces = array();
        $result = $sqlite->query('SELECT id_piece, nom_piece FROM pieces');
        while ($ligne = $result->fetchArray(SQLITE3_ASSOC)) $pieces[] = $ligne;
        $_SESSION['secret_piece'] = $pieces[array_rand($pieces)];

        $_SESSION['id_piece_actuelle'] = 6;
        $_SESSION['piece_actuelle'] = 'Hall';
        $_SESSION['nb_visites'] = 1;
        $_SESSION['nb_hypotheses'] = 0;
        $_SESSION['derniere_piece_hypothese'] = null;

        header('Location: piece.php?id=6');
        exit();
    }
}

$result = $sqlite->query('SELECT id_personnage, nom_personnage FROM personnages ORDER BY id_personnage');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Commencer une partie - Cluedo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h1>Commencer une nouvelle partie</h1>
        <form action="commencer.php" method="post">
            <label for="id_perso">Votre personnage :</label>
            <select id="id_perso" name="id_perso">
                <?php while ($personnage = $result->fetchArray(SQLITE3_ASSOC)): ?>
                    <option value="<?php echo (int)$personnage['id_personnage']; ?>"><?php echo htmlspecialchars($personnage['nom_personnage'], ENT_QUOTES, 'UTF-8'); ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit">Commencer</button>
        </form>
        <p><a href="cluedo.html">Retour à l'accueil</a></p>
    </main>
</body>
</html>
<?php $sqlite->close(); ?>
