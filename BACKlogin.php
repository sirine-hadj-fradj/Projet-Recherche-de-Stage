<?php
// Connexion à la base de données
$servername = "localhost";
$username = "root"; // Utilisateur de la base de données
$password = ""; // Mot de passe de la base de données
$dbname = "stagepro"; // Nom de la base de données

// Créer la connexion
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Récupérer les données du formulaire
$email = $_POST['email'];
$mot_de_passe = $_POST['mot_de_passe'];
$role = $_POST['role']; // Le rôle de l'utilisateur (étudiant ou entreprise)

if ($role === 'etudiant') {
    // Vérifier dans la table des étudiants
    $sql = "SELECT * FROM etudiants WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Si un étudiant est trouvé
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Vérifier le mot de passe
        if (password_verify($mot_de_passe, $user['mot_de_passe'])) {
            // Connexion réussie, redirection vers la page étudiante
            header("Location: recherche.php");
        } else {
            echo "Mot de passe incorrect";
        }
    } else {
        echo "Aucun étudiant trouvé avec cet email";
    }
} elseif ($role === 'entreprise') {
    // Vérifier dans la table des entreprises
    $sql = "SELECT * FROM entreprises WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Si une entreprise est trouvée
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Vérifier le mot de passe
        if (password_verify($mot_de_passe, $user['mot_de_passe'])) {
            // Connexion réussie, redirection vers la page entreprise
            header("Location: gestion_stage.html");
        } else {
            echo "Mot de passe incorrect";
        }
    } else {
        echo "Aucune entreprise trouvée avec cet email";
    }
} else {
    echo "Veuillez sélectionner un rôle valide";
}

$conn->close();
?>
