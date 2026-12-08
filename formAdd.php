<?php
// reprise de la session (slides 118-128)
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- formulaire envoyé en POST vers addPerson.php (slides 91-93 : _POST) -->
<form action="addPerson.php" method="post">
    <label>Nom :</label>
    <input type="text" name="nom" required><br>

    <label>Prénom :</label>
    <input type="text" name="prenom" required><br>

    <label>Points :</label>
    <input type="number" name="points" required><br>

    <button type="submit">Ajouter</button>
    <!-- annuler : simple lien de retour vers index.php -->
    <a href="index.php">Annuler</a>
</form>

</body>
</html>