<?php
// Connexion à la base de données
require_once 'db.php'; 

// Vérification si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données du formulaire
    $nomEntreprise = trim($_POST['nomEntreprise']);
    $emailEntreprise = trim($_POST['emailEntreprise']);
    $telephoneEntreprise = trim($_POST['telephoneEntreprise']);
    $adresseEntreprise = trim($_POST['adresseEntreprise']);
    $secteurActivite = trim($_POST['secteurActivite']);
    $autreSecteur = isset($_POST['autreSecteur']) ? trim($_POST['autreSecteur']) : null;
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Initialisation des erreurs
    $errors = [];

    // Validation des champs
    if (empty($nomEntreprise)) {
        $errors[] = "Le nom de l'entreprise est obligatoire.";
    }
    if (empty($emailEntreprise) || !filter_var($emailEntreprise, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'email est invalide.";
    }
    if (empty($password) || $password !== $confirm_password) {
        $errors[] = "Les mots de passe ne correspondent pas.";
    }
    if (empty($telephoneEntreprise)) {
        $errors[] = "Le numéro de téléphone est obligatoire.";
    }

    // Enregistrement dans la base de données si pas d'erreurs
    if (empty($errors)) {
        try {
            // Préparation de la requête
            $stmt = $pdo->prepare("
                INSERT INTO entreprise (nomEntreprise, emailEntreprise, telephoneEntreprise, adresseEntreprise, secteurActivite, mot_de_passe)
                VALUES (:nom, :email, :telephone, :adresse, :secteur, :mot_de_passe)
            ");
            $stmt->execute([
                'nom' => $nomEntreprise,
                'email' => $emailEntreprise,
                'telephone' => $telephoneEntreprise,
                'adresse' => $adresseEntreprise,
                'secteur' => $secteurActivite === "Autre" ? $autreSecteur : $secteurActivite,
                'mot_de_passe' => password_hash($password, PASSWORD_BCRYPT),
            ]);

            // Redirection vers la page d'accueil
            header("Location: acceuil.html");
            exit; // Arrête le script après redirection
        } catch (PDOException $e) {
            echo "<p style='color: red;'>Erreur lors de l'enregistrement : " . $e->getMessage() . "</p>";
        }
    } else {
        // Affichage des erreurs
        foreach ($errors as $error) {
            echo "<p style='color: red;'>$error</p>";
        }
        // Redirection après 2 secondes
        header("Refresh:2; url=acceuil.html");
    }
}
?>
