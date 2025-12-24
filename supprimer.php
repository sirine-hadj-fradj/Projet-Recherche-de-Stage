<?php
// Connexion à la base de données
require_once 'db.php';

// Variable pour afficher un message
$message = '';

// Si la méthode est POST (formulaire soumis)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer l'ID de l'offre à supprimer
    $id = $_POST['offerIdToDelete'];
    // Vérifier si l'ID est valide
    if (empty($id) || !is_numeric($id) || $id <= 0) {
        $message = "L'ID doit être un nombre valide et supérieur à 0.";
    } else {
        // Requête SQL pour vérifier si l'offre existe avant de la supprimer
        $sqlCheck = "SELECT COUNT(*) FROM offres WHERE id = :id";
        $stmtCheck = $pdo->prepare($sqlCheck);
        $stmtCheck->bindParam(':id', $id);
        $stmtCheck->execute();
        $count = $stmtCheck->fetchColumn();

        if ($count == 0) {
            // Si l'ID n'existe pas dans la base de données
            $message = "L'ID spécifié n'existe pas dans la base de données.";
        } else {
            // Requête SQL pour supprimer l'offre de la base de données
            $sql = "DELETE FROM offres WHERE id = :id";
            
            try {
                // Préparation de la requête
                $stmt = $pdo->prepare($sql);
                $stmt->bindParam(':id', $id);
                
                // Exécution de la requête
                $stmt->execute(); 

                // Message de succès
                $message = "Offre supprimée avec succès!";
                
                // Redirection après 1 seconde
                header("Refresh:1; url=acceuil.html"); // Redirige vers la page d'accueil après la suppression
            } catch (PDOException $e) {
                // Message d'erreur
                $message = "Erreur : " . $e->getMessage();
            }
        }
    }
}
?>
