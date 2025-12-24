<?php
// Connexion à la base de données
require_once 'db.php';

// Variable pour afficher un message
$message = '';

// Si la méthode est POST (formulaire soumis)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer les données envoyées par le formulaire
    $id = $_POST['id']; // ID de l'offre à modifier
    $title = $_POST['editTitle']; // Nouveau titre
    $description = $_POST['editDescription']; // Nouvelle description
    $pubDate = $_POST['editPubDate']; // Nouvelle date de publication
    $deadline = $_POST['editDeadline']; // Nouvelle date de fin

    // Vérifier si l'ID est valide et non vide
    if (empty($id) || !is_numeric($id) || $id <= 0) {
        $message = "L'ID doit être un nombre valide et supérieur à 0.";
    } else {
        // Requête SQL pour vérifier si l'offre avec cet ID existe déjà
        $sqlCheck = "SELECT COUNT(*) FROM offres WHERE id = :id";
        $stmtCheck = $pdo->prepare($sqlCheck);
        $stmtCheck->bindParam(':id', $id);
        $stmtCheck->execute();
        $count = $stmtCheck->fetchColumn();

        if ($count == 0) {
            // Si l'ID n'existe pas dans la base de données
            $message = "L'ID spécifié n'existe pas dans la base de données.";
        } else {
            // Requête SQL pour modifier l'offre dans la base de données
            $sql = "UPDATE offres SET titre = :title, description = :description, dateDebut = :pubDate, dateFin = :deadline WHERE id = :id";
            
            try {
                // Préparation de la requête
                $stmt = $pdo->prepare($sql);
                $stmt->bindParam(':id', $id);
                $stmt->bindParam(':title', $title);
                $stmt->bindParam(':description', $description);
                $stmt->bindParam(':pubDate', $pubDate);
                $stmt->bindParam(':deadline', $deadline);
                
                // Exécution de la requête
                $stmt->execute(); 

                // Message de succès
                $message = "Offre modifiée avec succès!";
                
                // Redirection après 1 seconde
                header("Refresh:1; url=acceuil.html"); // Redirige vers la page d'accueil après l'update
            } catch (PDOException $e) {
                // Message d'erreur
                $message = "Erreur : " . $e->getMessage();
            }
        }
    }
}
?>