<?php
require_once "db.php";                       // connexion
$stmt = $pdo->query("SELECT * FROM person"); // requete de lecture
$persons = $stmt->fetchAll(PDO::FETCH_ASSOC); // tableau associatif
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>Persons</title></head>
<body>
<h1>Result:</h1>
<table border="1">
<?php foreach ($persons as $p) { ?>
    <!-- une ligne HTML par ligne de la table -->
    <tr>
        <td><?= htmlspecialchars($p["id"]) ?></td>
        <td><?= htmlspecialchars($p["nom"]) ?></td>
        <td><?= htmlspecialchars($p["prenom"]) ?></td>
        <td><?= htmlspecialchars($p["points"]) ?></td>
    </tr>
<?php } ?>
</table>
</body></html>