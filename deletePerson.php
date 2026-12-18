<?php
require_once "db.php";
// id recu du formulaire
$id = $_POST["valId"] ?? 0;

// Supprime la ligne qui a cet id
$stmt = $pdo->prepare("DELETE FROM person WHERE id = :id");
$stmt->execute([":id" => $id]);

header("Location: index.php");
exit;