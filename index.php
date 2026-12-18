<?php
require_once "db.php";
// Lecture de toutes les personnes
$persons = $pdo->query("SELECT * FROM person")->fetchAll(PDO::FETCH_ASSOC);

// Nombre de lignes et total des points
$nbLignes = count($persons);
$totalPoints = 0;
foreach ($persons as $p) { $totalPoints += $p["points"]; }
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>Gestion des personnes</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
    <table>
        <thead><tr><th>N°</th><th>Nom</th><th>Prénom</th><th>Points</th></tr></thead>
        <tbody>
        <?php foreach ($persons as $p) { ?>
            <!-- une ligne par personne en base -->
            <tr>
                <td><?= htmlspecialchars($p["id"]) ?></td>
                <td><?= htmlspecialchars($p["nom"]) ?></td>
                <td><?= htmlspecialchars($p["prenom"]) ?></td>
                <td><?= htmlspecialchars($p["points"]) ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
    <div class="footer-info">
        <span id="nbLignes"><?= $nbLignes ?> ligne(s)</span>
        <span id="totalPoints">Total point(s)= <?= $totalPoints ?></span>
    </div>
    <!-- boutons de navigation -->
    <div class="buttons">
        <a href="dataJson.php" class="btn btn-gold">Console Tableau</a>
        <a href="formDelete.php" class="btn btn-red">Supprimer</a>
        <a href="formUpdate.php" class="btn btn-black">Modifier</a>
        <a href="formAdd.php" class="btn btn-green">Ajouter</a>
    </div>
</div>
</body></html>