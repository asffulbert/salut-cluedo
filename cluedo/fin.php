<?php
// Page de fin de partie avec recapitulatif
// Reprise du message de __php.php : "felicitation vous avez finit le jeu"


session_start(); //permet conserver les donne d'apres vu sur internet

if (!isset($_SESSION['crime_perso'])) {
    header('Location: cluedo.html');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Cluedo - Victoire !</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="conteneur">
        <header>
            <h1>Félicitations, vous avez fini le jeu !</h1>
        </header>

        <nav>
            <a href="cluedo.html">Accueil</a>
            <a href="presentation.php">Présentation</a>
            <a href="index.php?action=nouveau">Nouvelle partie</a>
        </nav>

        <main>
            <div class="boite">
                <p class="indice">
                    L'hypothèse est bonne ! Félicitations vous avez résolu le mystère du crime !
                </p>
            </div>

            <div class="boite">
                <h2>Récapitulatif de la partie</h2>
                <table>
                    <tr>
                        <th>Détail</th>
                        <th>Résultat</th>
                    </tr>
                    <tr>
                        <td>Votre personnage</td>
                        <td><?php echo $_SESSION['joueur']; ?></td>
                    </tr>
                    <tr>
                        <td>Le coupable</td>
                        <td><strong><?php echo $_SESSION['crime_perso']['nom_personnage']; ?></strong></td>
                    </tr>
                    <tr>
                        <td>L'arme du crime</td>
                        <td><strong><?php echo $_SESSION['crime_arme']['nom_arme']; ?></strong></td>
                    </tr>
                    <tr>
                        <td>Le lieu du crime</td>
                        <td><strong><?php echo $_SESSION['crime_piece']['nom_piece']; ?></strong></td>
                    </tr>
                    <tr>
                        <td>Nombre total de pièces visitées</td>
                        <td><?php echo $_SESSION['nb_visites']; ?></td>
                    </tr>
                    <tr>
                        <td>Nombre total d'hypothèses formulées</td>
                        <td><?php echo $_SESSION['nb_hypotheses']; ?></td>
                    </tr>
                </table>
            </div>

            <div class="boite">
                <p>
                    <a href="index.php?action=nouveau" class="bouton">Recommencer une nouvelle partie</a>
                </p>
                <p>
                    <a href="cluedo.html">Retourner à l'accueil</a>
                </p>
            </div>
        </main>
    </div>

</body>
</html>
