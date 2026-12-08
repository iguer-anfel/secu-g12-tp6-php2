<?php
// ouverture de la session  (slides 118-128)
session_start();

// traitement avec $_SERVER (slide 77)
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Récupération des champs  ( slides 91-93)
    $nom    = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $points = $_POST['points'] ?? '';

    // condition  (slide 67)
    if ($nom !== '' && $prenom !== '' && is_numeric($points)) {
        // ajout d'une nouvelle ligne à la fin du tableau (slides 63-64)
        // (int) : conversion de type / casting (slide 62)
        $_SESSION['persons'][] = [
            "nom"    => $nom,
            "prenom" => $prenom,
            "points" => (int)$points
        ];
    }
}


header('Location: index.php');
exit;