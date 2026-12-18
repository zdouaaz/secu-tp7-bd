<?php
// Connexion PDO a la base db_persons
$host = "localhost";   // serveur MySQL
$port = 3306;          // port MySQL
$dbname = "db_persons";
$user = "root";
$password = "";        // vide par defaut

try {
    // Chaine de configuration du connecteur
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8";
    // Creation de l'instance PDO = connexion au SGBD
    $pdo = new PDO($dsn, $user, $password);
    // Afficher les erreurs SQL sous forme d'exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}