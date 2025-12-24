<?php
$host = 'localhost'; // Hôte de la base de données
$db = 'stage'; // Nom de la base de données
$user = 'root'; // Utilisateur de la base de données
$pass = ''; // Mot de passe de la base de données

try {
    // Connexion à la base de données avec PDO
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    // Configuration pour lancer des exceptions en cas d'erreurs
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
    exit();
}
?>
