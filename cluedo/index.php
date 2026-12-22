<?php
session_start();

if (isset($_GET['recommencer'])) {
    unset($_SESSION['secret_perso']);
    unset($_SESSION['secret_arme']);
    unset($_SESSION['secret_piece']);
}

header('Location: piece.php?id=6');
exit();
