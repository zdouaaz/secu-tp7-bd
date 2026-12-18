<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>Supprimer</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="container form-box">
<h2>Supprimer une personne</h2>
<form action="deletePerson.php" method="POST">
    <p><label for="form_id">id:</label>
       <input type="number" name="valId" id="form_id" required></p>
    <button type="submit" class="btn btn-red">Supprimer</button>
    <a href="index.php" class="btn btn-gray">Annuler</a>
</form>
</div>
</body></html>