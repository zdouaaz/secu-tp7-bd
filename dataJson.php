<?php
require_once "db.php";
// Lecture des donnees et conversion en JSON
$persons = $pdo->query("SELECT * FROM person")->fetchAll(PDO::FETCH_ASSOC);
$json = json_encode($persons, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>JSON</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="container form-box">
    <h2>Données (JSON)</h2>
    <pre><?= htmlspecialchars($json) ?></pre>
    <a href="index.php" class="btn btn-red">Retour</a>
</div>
</body></html>