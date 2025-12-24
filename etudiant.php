<?php
// Connexion à la base de données
require_once 'db.php'; // Assurez-vous que db.php contient la configuration de la connexion à la base de données

// Vérification si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données du formulaire
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $cin = trim($_POST['cin']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $ville = trim($_POST['ville']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Initialisation des erreurs
    $errors = [];

    // Validation des champs
    if (empty($nom)) {
        $errors[] = "Le nom est obligatoire.";
    }
    if (empty($prenom)) {
        $errors[] = "Le prénom est obligatoire.";
    }
    if (empty($cin) || !preg_match('/^\d{8}$/', $cin)) {
        $errors[] = "Le CIN doit contenir exactement 8 chiffres.";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'email est invalide.";
    }
    if (empty($telephone) || !preg_match('/^\d{8}$/', $telephone)) {
        $errors[] = "Le numéro de téléphone doit contenir exactement 8 chiffres.";
    }
    if (empty($ville)) {
        $errors[] = "La ville est obligatoire.";
    }
    if (empty($password) || strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/\d/', $password)) {
        $errors[] = "Le mot de passe doit contenir au moins 8 caractères, une majuscule et un chiffre.";
    }
    if ($password !== $confirm_password) {
        $errors[] = "Les mots de passe ne correspondent pas.";
    }

    // Enregistrement dans la base de données si pas d'erreurs
    if (empty($errors)) {
        try {
            // Préparation de la requête pour insérer les données de l'étudiant
            $stmt = $pdo->prepare("
                INSERT INTO etudiant (cin, nom, prenom, email, telephone, ville, password)
                VALUES (:cin, :nom, :prenom, :email, :telephone, :ville, :password)
            ");
            $stmt->execute([
                'cin' => $cin,
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'telephone' => $telephone,
                'ville' => $ville,
                'password' => password_hash($password, PASSWORD_BCRYPT), // Hachage du mot de passe pour sécurité
            ]);

            // Redirection vers la page de confirmation ou d'accueil
            header("Location: acceuil.html");
            exit; // Arrête le script après la redirection
        } catch (PDOException $e) {
            echo "<p style='color: red;'>Erreur lors de l'enregistrement : " . $e->getMessage() . "</p>";
        }
    } else {
        // Affichage des erreurs
        foreach ($errors as $error) {
            echo "<p style='color: red;'>$error</p>";
        }
        // Redirection après 3 secondes
        header("Refresh:3; url=inscription.html");
    }
}
?>
