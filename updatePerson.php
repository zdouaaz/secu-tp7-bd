<?php
require_once "db.php";
// Donnees recues du formulaire
$id = $_POST["valId"] ?? 0;
$nom = $_POST["valNom"] ?? "";
$prenom = $_POST["valPrenom"] ?? "";
$points = $_POST["valPoints"] ?? 0;

// Modifie uniquement la ligne qui a cet id
$stmt = $pdo->prepare("UPDATE person SET nom=:nom, prenom=:prenom, points=:points WHERE id=:id");
$stmt->execute([":nom" => $nom, ":prenom" => $prenom, ":points" => $points, ":id" => $id]);

header("Location: index.php");
exit;