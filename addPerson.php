<?php
require_once "db.php";
// Donnees recues du formulaire
$nom = $_POST["valNom"] ?? "";
$prenom = $_POST["valPrenom"] ?? "";
$points = $_POST["valPoints"] ?? 0;

// Requete preparee (protege contre l'injection SQL)
$stmt = $pdo->prepare("INSERT INTO person (nom, prenom, points) VALUES (:nom, :prenom, :points)");
$stmt->execute([":nom" => $nom, ":prenom" => $prenom, ":points" => $points]);

// Redirection vers la page principale
header("Location: index.php");
exit;