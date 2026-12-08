<?php
// reprise de la session  (slides 118-128)
session_start();

// recupération du tableau  (slides 63-64)
$persons = $_SESSION['persons'] ?? [];

// calcul du nombre de lignes fonctions natives(slides 129-130)
$lignes = count($persons);
$points = array_sum(array_column($persons, 'points'));

// encodage JSON avec json_encode (slides 131-132 : JSON)
$json = json_encode([
    "data"   => $persons,
    "lignes" => $lignes,
    "points" => $points
], JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>


<p><?= htmlspecialchars($json) ?></p>


<form action="index.php" method="get">
    <button type="submit">Retour</button>
</form>

</body>
</html>