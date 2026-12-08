<?php
// Fichier pour commencer une nouvelle partie
// Fait par un etudiant BTS SIO 1ere annee

session_start();

$bdd_fichier = 'cluedo.db';
$sqlite = new SQLite3($bdd_fichier);

// Si le formulaire a ete envoye en POST, on initialise la partie
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_perso'])) {

    // On recupere les infos du personnage choisi par le joueur
    $id_choisi = (int)$_POST['id_perso'];
    $req = $sqlite->prepare('SELECT nom_personnage, couleur FROM personnages WHERE id_personnage = :id');
    $req->bindValue(':id', $id_choisi, SQLITE3_INTEGER);
    $res = $req->execute();
    $perso_choisi = $res->fetchArray(SQLITE3_ASSOC);

    $_SESSION['joueur_perso'] = $perso_choisi['nom_personnage'];
    $_SESSION['joueur_couleur'] = $perso_choisi['couleur'];

    // 1. Tirage aleatoire d un personnage (le meurtrier)
    $req_persos = $sqlite->query('SELECT id_personnage, nom_personnage FROM personnages');
    $tableau_persos = array();
    while ($ligne = $req_persos->fetchArray(SQLITE3_ASSOC)) {
        $tableau_persos[] = $ligne;
    }
    $cle_hasard_p = array_rand($tableau_persos);
    $_SESSION['secret_perso'] = $tableau_persos[$cle_hasard_p];

    // 2. Tirage aleatoire d une arme (arme du crime)
    $req_armes = $sqlite->query('SELECT id_arme, nom_arme FROM armes');
    $tableau_armes = array();
    while ($ligne = $req_armes->fetchArray(SQLITE3_ASSOC)) {
        $tableau_armes[] = $ligne;
    }
    $cle_hasard_a = array_rand($tableau_armes);
    $_SESSION['secret_arme'] = $tableau_armes[$cle_hasard_a];

    // 3. Tirage aleatoire d une piece (lieu du crime)
    $req_pieces = $sqlite->query('SELECT id_piece, nom_piece FROM pieces');
    $tableau_pieces = array();
    while ($ligne = $req_pieces->fetchArray(SQLITE3_ASSOC)) {
        $tableau_pieces[] = $ligne;
    }
    $cle_hasard_pi = array_rand($tableau_pieces);
    $_SESSION['secret_piece'] = $tableau_pieces[$cle_hasard_pi];

    // Le joueur commence dans le Hall
    $req_hall = $sqlite->prepare('SELECT id_piece, nom_piece FROM pieces WHERE nom_piece LIKE :nom');
    $req_hall->bindValue(':nom', '%Hall%', SQLITE3_TEXT);
    $res_hall = $req_hall->execute();
    $hall = $res_hall->fetchArray(SQLITE3_ASSOC);

    if ($hall) {
        $_SESSION['id_piece_actuelle'] = $hall['id_piece'];
    } else {
        $_SESSION['id_piece_actuelle'] = $tableau_pieces[0]['id_piece'];
    }

    // Initialisation des compteurs et des messages
    $_SESSION['nb_visites'] = 1;
    $_SESSION['nb_hypotheses'] = 0;
    $_SESSION['derniere_piece_hypothese'] = 0;
    $_SESSION['message_indice'] = '';
    $_SESSION['message_erreur'] = '';

    // On ferme la bdd
    $sqlite->close();

    // Redirection vers la page de la piece
    header('Location: piece.php');
    exit();
}

// Si on est en GET, on affiche la page de choix du personnage
$req_liste_persos = $sqlite->query('SELECT id_personnage, nom_personnage, couleur FROM personnages');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Cluedo - Choix du personnage</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="conteneur">
        <h1>Commencer une nouvelle partie</h1>

        <div class="boite">
            <h2>Sélectionnez votre personnage</h2>
            <p>Veuillez choisir le personnage que vous allez incarner pour cette enquête :</p>

            <form action="commencer.php" method="POST">
                <p>
                    <label for="id_perso">Personnage :</label>
                    <select name="id_perso" id="id_perso">
                        <?php
                        while ($p = $req_liste_persos->fetchArray(SQLITE3_ASSOC)) {
                            echo '<option value="' . $p['id_personnage'] . '">' . $p['nom_personnage'] . '</option>';
                        }
                        ?>
                    </select>
                </p>
                <p>
                    <button type="submit">Valider et commencer la partie</button>
                </p>
            </form>
        </div>

        <p>
            <a href="index.html">Retour à la page d'accueil</a>
        </p>
    </div>

</body>
</html>
<?php
$sqlite->close();
?>