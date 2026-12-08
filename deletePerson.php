<?php
// ouverture de la session  (slides 118-128)
session_start();

// traitement avec $_SERVER (slide 77)
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // récupération de l'ID saisi (_POST, slides 91-93)
    // (int) : casting en entier (slide 62)
    $id = (int)($_POST['id'] ?? 0);

    // Le n° affiché commence à 1, mais les indices du tableau commencent à 0 (slides 63-64)
    $index = $id - 1;

    // condition  (slide 67)
    if (isset($_SESSION['persons'][$index])) {
        
        unset($_SESSION['persons'][$index]);

        //fonctions natives (slides 129-130)
        $_SESSION['persons'] = array_values($_SESSION['persons']);
    }
}


header('Location: index.php');
exit;