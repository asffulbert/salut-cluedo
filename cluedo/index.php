    <?php
session_start();
    $sqlite = new SQLite3('cluedo.db');
if (isset($_GET['recommencer'])) {
    unset($_SESSION['secret_perso']);
    unset($_SESSION['derniere_piece_hypothese']);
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
<?php   
echo "vous ete dans le hall";
echo $_GET["hall"];
$arme = "chandelier";

    $arme = $_GET["arme"];

if ($arme == "chandelier") {
    echo "vous avez choisi le chandelier";
} elseif ($arme == "couteau") {
    echo "vous avez choisi le couteau";
} elseif ($arme == "revolver") {
    echo "vous avez choisi le pistolet";
} else {
    echo "vous n'avez pas choisi d'arme";
}   
$arm = "couteau";
$arme = $_GET["arme"];

if ($arme == "couteau") {
    echo "vous avez choisi le couteau";
} elseif ($arme == "corde") {
    echo "vous avez choisi la corde";
} else {
    echo "vous n'avez pas choisi d'arme";
} 
$arme2 = "cle anglaise";
$arme2 = $_GET["arme2"];
if($arme2 == "cle anglaise"){
    echo "la cle anglaise est votre arme";  
}else{
    echo "vous n ' avez pas choisit d'arme";

}
$arme3 = "bar de fer";
$arme3 = $_GET["arme3"];
if($arme3 == "bar de fer"){
    echo "bar fer est pris ";
}
else{
    echo " bar de fer est pas saisir";
}
if (isset($_GET["index "])) {
 echo $_GET["hall"];

}
if ($_GET["page"]=="hall"){
    include "?php.php";
}
if ($_GET["page"]=="salon"){
    include "index.php";
}
echo "quel est ton hypothese";
echo "bonne chance";
