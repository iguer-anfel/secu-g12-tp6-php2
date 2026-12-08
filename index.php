<?php
// ouverture/reprise de la session (slides 118-128)
session_start();

// $persons : tableau associatif  (slides 63-64)
// condition (slide 67 )
if (!isset($_SESSION['persons'])) {
    $_SESSION['persons'] = [
        ["nom" => "nom1", "prenom" => "prenom1", "points" => 5],
        ["nom" => "nom2", "prenom" => "prenom2", "points" => 10],
        ["nom" => "nom3", "prenom" => "prenom3", "points" => 15],
    ];
}

//recuperation  tableau depuis la session (slides 118-128)
$persons = $_SESSION['persons'];

// fonctions natives (slides 129-130)
$lignes = count($persons);
$points = array_sum(array_column($persons, 'points'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP6 PHP - Gestion des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div id="table_container">

    <table>
        <tr>
            <th>N°</th><th>Nom</th><th>Prénom</th><th>Points</th><th>Select</th>
        </tr>

        <?php
        // boucle foreach(slide 69 : boucles)
        // PHP mélangé avec du HTML (slide 58)
        foreach ($persons as $i => $p): ?>
            <tr class="row">
                <td class="col_number"><?= $i + 1 ?></td>
                <td class="col_text"><?= htmlspecialchars($p['nom']) ?></td>
                <td class="col_text"><?= htmlspecialchars($p['prenom']) ?></td>
                <td class="col_number"><?= $p['points'] ?></td>
                <td class="col_chkbox"><input type="checkbox"></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <!-- espace résumé : p1 = nombre de lignes, p3 = total des points -->
    <div id="container_summary">
        <p id="p1"><?= $lignes ?> ligne(s)</p>
        <p id="p3">Total point(s)= <?= $points ?></p>
    </div>

    <!-- boutons : chacun envoie vers une autre page -->
    <div id="container_btn">
        <form action="dataJson.php" method="get">
            <button type="submit" class="btn-consol">Console Tableau</button>
        </form>
        <form action="formDelete.php" method="get">
            <button type="submit" class="btn-del">Supprimer</button>
        </form>
        <form action="formAdd.php" method="get">
            <button type="submit" class="btn-add">Ajouter</button>
        </form>
    </div>

</div>

</body>
</html>