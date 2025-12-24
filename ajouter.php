<?php
// Inclure la connexion à la base de données
require_once 'db.php';

// Variable pour afficher un message
$message = '';

// Si la méthode est POST (formulaire soumis)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer les données envoyées par le formulaire
    $id = $_POST['offerIdToAjouter']; // Saisie manuelle de l'ID
    $nomEntreprise = $_POST['nomEntreprise'];
    $title = $_POST['newTitle'];
    $secteurActivite = $_POST['secteurActivite'];
    $autreSecteur = isset($_POST['autreSecteur']) ? $_POST['autreSecteur'] : '';
    $ville = $_POST['ville'];
    $description = $_POST['newDescription'];
    $pubDate = $_POST['newPubDate'];
    $deadline = $_POST['newDeadline'];

    // Vérifier si l'ID est valide et non vide
    if (empty($id) || $id <= 0) {
        $message = "L'ID doit être un nombre positif valide.";
    } else {
        try {
            // Vérifier si l'ID existe déjà dans la base de données
            $sqlCheck = "SELECT COUNT(*) FROM offres WHERE id = :id";
            $stmtCheck = $pdo->prepare($sqlCheck);
            $stmtCheck->bindParam(':id', $id);
            $stmtCheck->execute();
            $count = $stmtCheck->fetchColumn();

            if ($count > 0) {
                // Si l'ID existe déjà, afficher un message d'erreur
                $message = "L'ID $id existe déjà. Veuillez en choisir un autre.";
            } else {
                // Si "Autre" est sélectionné, utiliser la valeur de "autreSecteur"
                if ($secteurActivite == "Autre" && !empty($autreSecteur)) {
                    $secteurActivite = $autreSecteur;
                }

                // Requête SQL pour insérer l'offre dans la base de données
                $sql = "INSERT INTO offres (id, titre, nomEntreprise, description, secteurActivite, ville, dateDebut, dateFin) 
                        VALUES (:id, :title, :nomEntreprise, :description, :secteurActivite, :ville, :pubDate, :deadline)";

                // Préparation de la requête
                $stmt = $pdo->prepare($sql);
                $stmt->bindParam(':id', $id);
                $stmt->bindParam(':nomEntreprise', $nomEntreprise);
                $stmt->bindParam(':title', $title);
                $stmt->bindParam(':secteurActivite', $secteurActivite);
                $stmt->bindParam(':ville', $ville);
                $stmt->bindParam(':description', $description);
                $stmt->bindParam(':pubDate', $pubDate);
                $stmt->bindParam(':deadline', $deadline);

                // Exécution de la requête
                $stmt->execute(); 

                // Message de succès
                $message = "Offre ajoutée avec succès!";
                
                // Redirection après 1 seconde
                header("Refresh:1; url=acceuil.html"); // Redirige vers la page d'accueil après l'ajout
                exit(); // S'assurer que le script s'arrête après la redirection
            }
        } catch (PDOException $e) {
            // Message d'erreur en cas d'exception
            $message = "Erreur : " . $e->getMessage();
        }
    }
}

// Afficher le message (peut être affiché sur la page)
echo $message;
?>
