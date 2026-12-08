<?php
// reprise de la session (slides 118-128)
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- formulaire envoyé en POST vers deletePerson.php (slides 91-93 : _POST) -->
<form action="deletePerson.php" method="post">
    <label>ID :</label>
    <input type="number" name="id" min="1" required><br>

    <button type="submit">Supprimer</button>
    <!-- annuler : retour vers index.php -->
    <a href="index.php">Annuler</a>
</form>

</body>
</html>