<?php
session_start();

$sqlite = new SQLite3('cluedo.db');

if (!isset($_SESSION['secret_perso'])) {
    $personnages = array();
    $result = $sqlite->query('SELECT id_personnage, nom_personnage FROM personnages');
    while ($ligne = $result->fetchArray(SQLITE3_ASSOC)) {
        $personnages[] = $ligne;
    }
    $_SESSION['secret_perso'] = $personnages[array_rand($personnages)];

    $armes = array();
    $result = $sqlite->query('SELECT id_arme, nom_arme FROM armes');
    while ($ligne = $result->fetchArray(SQLITE3_ASSOC)) {
        $armes[] = $ligne;
    }
    $_SESSION['secret_arme'] = $armes[array_rand($armes)];

    $pieces = array();
    $result = $sqlite->query('SELECT id_piece, nom_piece FROM pieces');
    while ($ligne = $result->fetchArray(SQLITE3_ASSOC)) {
        $pieces[] = $ligne;
    }
    $_SESSION['secret_piece'] = $pieces[array_rand($pieces)];

    $_SESSION['nb_visites'] = 1;
    $_SESSION['nb_hypotheses'] = 0;
    $_SESSION['derniere_piece_hypothese'] = null;
}

$id_piece = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id_piece) {
    $id_piece = 6;
}

$requete_piece = $sqlite->prepare('SELECT id_piece, nom_piece FROM pieces WHERE id_piece = :id');
$requete_piece->bindValue(':id', $id_piece, SQLITE3_INTEGER);
$piece = $requete_piece->execute()->fetchArray(SQLITE3_ASSOC);

if (!$piece) {
    header('Location: piece.php?id=6');
    exit();
}

$sql_portes = 'SELECT DISTINCT adj.id_piece, adj.nom_piece
               FROM portes
               JOIN pieces AS adj ON adj.id_piece = CASE
                   WHEN portes.id_piece1 = :id THEN portes.id_piece2
                   ELSE portes.id_piece1
               END
               WHERE portes.id_piece1 = :id OR portes.id_piece2 = :id
               ORDER BY adj.nom_piece';
$requete_portes = $sqlite->prepare($sql_portes);
$requete_portes->bindValue(':id', $id_piece, SQLITE3_INTEGER);
$result_portes = $requete_portes->execute();
$portes = array();
while ($ligne = $result_portes->fetchArray(SQLITE3_ASSOC)) {
    $portes[] = $ligne;
}

$personnages = array();
$result = $sqlite->query('SELECT id_personnage, nom_personnage FROM personnages ORDER BY id_personnage');
while ($ligne = $result->fetchArray(SQLITE3_ASSOC)) $personnages[] = $ligne;

$armes = array();
$result = $sqlite->query('SELECT id_arme, nom_arme FROM armes ORDER BY id_arme');
while ($ligne = $result->fetchArray(SQLITE3_ASSOC)) $armes[] = $ligne;

$pieces = array();
$result = $sqlite->query('SELECT id_piece, nom_piece FROM pieces ORDER BY id_piece');
while ($ligne = $result->fetchArray(SQLITE3_ASSOC)) $pieces[] = $ligne;

$_SESSION['piece_actuelle'] = $piece['nom_piece'];
$_SESSION['id_piece_actuelle'] = $id_piece;

function e($texte) {
    return htmlspecialchars((string)$texte, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title><?php echo e($piece['nom_piece']); ?> - Cluedo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <a href="cluedo.html">Accueil</a>
            <a href="presentation.php">Présentation</a>
            <a href="index.php?recommencer=1">Recommencer</a>
        </nav>
    </header>
    <main>
        <h1>Vous êtes dans <?php echo e($piece['nom_piece']); ?></h1>
        <p>Pièces adjacentes :</p>
        <ul>
            <?php foreach ($portes as $porte): ?>
                <li><a href="piece.php?id=<?php echo (int)$porte['id_piece']; ?>&amp;visite=1"><?php echo e($porte['nom_piece']); ?></a></li>
            <?php endforeach; ?>
        </ul>

        <h2>Faire une hypothèse</h2>
        <?php if ((int)$_SESSION['derniere_piece_hypothese'] === (int)$id_piece): ?>
            <p>Vous avez déjà fait une hypothèse dans cette pièce. Changez de pièce.</p>
        <?php else: ?>
            <form action="hypothese.php" method="post">
                <input type="hidden" name="piece_actuelle" value="<?php echo e($piece['nom_piece']); ?>">
                <input type="hidden" name="id_piece_actuelle" value="<?php echo (int)$id_piece; ?>">
                <input type="hidden" name="url_retour" value="piece.php?id=<?php echo (int)$id_piece; ?>">

                <label for="suspect">Qui est le coupable ?</label>
                <select id="suspect" name="suspect">
                    <?php foreach ($personnages as $personnage): ?>
                        <option value="<?php echo (int)$personnage['id_personnage']; ?>"><?php echo e($personnage['nom_personnage']); ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="arme">Avec quelle arme ?</label>
                <select id="arme" name="arme">
                    <?php foreach ($armes as $arme): ?>
                        <option value="<?php echo (int)$arme['id_arme']; ?>"><?php echo e($arme['nom_arme']); ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="piece">Dans quelle pièce ?</label>
                <select id="piece" name="piece">
                    <?php foreach ($pieces as $lieu): ?>
                        <option value="<?php echo (int)$lieu['id_piece']; ?>" <?php if ((int)$lieu['id_piece'] === (int)$id_piece) echo 'selected'; ?>><?php echo e($lieu['nom_piece']); ?></option>
                    <?php endforeach; ?>
                </select>

                <button type="submit">Tester l'hypothèse</button>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>
<?php $sqlite->close(); ?>
