<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>Modifier</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="container form-box">
<h2>Modifier une personne</h2>
<form action="updatePerson.php" method="POST">
    <!-- id de la personne a modifier -->
    <p><label for="form_id">id:</label>
       <input type="number" name="valId" id="form_id" required></p>
    <p><label for="form_nom">Nom:</label>
       <input type="text" name="valNom" id="form_nom" required></p>
    <p><label for="form_prenom">Prénom:</label>
       <input type="text" name="valPrenom" id="form_prenom" required></p>
    <p><label for="form_points">Points:</label>
       <input type="number" step="any" name="valPoints" id="form_points" required></p>
    <button type="submit" class="btn btn-black">Edit</button>
    <a href="index.php" class="btn btn-red">Annuler</a>
</form>
</div>
</body></html>