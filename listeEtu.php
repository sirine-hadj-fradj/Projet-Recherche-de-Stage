<?php
// Connexion à la base de données
$serveur = "localhost";
$utilisateur = "root";
$motDePasse = "";
$nomBaseDeDonnees = "stage"; // Remplacez par le nom de votre base de données

$connexion = mysqli_connect($serveur, $utilisateur, $motDePasse, $nomBaseDeDonnees);

// Vérification de la connexion
if (!$connexion) {
    die("La connexion a échoué : " . mysqli_connect_error());
}

// Requête pour récupérer les étudiants
$requete = "SELECT cin, nom, prenom, email, telephone, ville FROM etudiant";
$resultat = mysqli_query($connexion, $requete);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des étudiants</title>
    <style>
    body, html {
        margin: 0;
        padding: 0;
        overflow-y: auto;
    }
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f0f8ff; /* Bleu doux pour une meilleure lisibilité */
        display: flex;
        flex-direction: column; /* Alignement en colonne */
        align-items: center;
        color: #333;
        min-height: 100vh;
    }
    h1 {
        margin-top: 20px;
        font-size: 2rem;
        text-align: center;
        color: #004d61; /* Couleur du titre */
    }
    table {
        width: 90%; /* Réduction de la largeur pour un centrage esthétique */
        border-collapse: collapse;
        margin: 20px 0;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Effet de légère ombre */
        background-color: #ffffff; /* Fond blanc pour le tableau */
        z-index: 2;
    }
    th, td {
        padding: 10px;
        text-align: left;
        border: 1px solid #ddd;
    }
    th {
        background-color: #004d61; /* Bleu foncé */
        color: #ffffff;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    tr:nth-child(even) {
        background-color: #f9f9f9; /* Lignes alternées */
    }
    tr:hover {
        background-color: #e0f7fa; /* Surlignage des lignes au survol */
    }
    body::before {
    content: "SahelStagePro";
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 100px;
    font-weight: bold;
    color: rgba(0, 0, 0, 0.1); /* Texte très transparent */
    animation: textFade 6s ease-in-out infinite; /* Animation sur le texte */
    z-index: 1;
}
        @keyframes textFade {
    0% {
        opacity: 0.5;
        transform: translate(-50%, -50%) scale(1);
    }
    50% {
        opacity: 1;
        transform: translate(-50%, -50%) scale(1.1);
    }
    100% {
        opacity: 0.5;
        transform: translate(-50%, -50%) scale(1);
    }
}
    p {
        margin-top: 20px;
        font-size: 1.2rem;
        color: #666;
    }
</style>

    </style>
</head>
<body>
    <h1>Liste des étudiants</h1>

    <?php
    // Vérification des résultats
    if (mysqli_num_rows($resultat) > 0) {
        echo "<table>";
        echo "<tr>
                <th>CIN</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Adresse</th>
              </tr>";

        // Affichage des données des étudiants
        while ($row = mysqli_fetch_assoc($resultat)) {
            echo "<tr>
                    <td>{$row['cin']}</td>
                    <td>{$row['nom']}</td>
                    <td>{$row['prenom']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['telephone']}</td>
                    <td>{$row['ville']}</td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "<p>Aucun étudiant trouvé.</p>";
    }

    // Fermeture de la connexion
    mysqli_close($connexion);
    ?>
    
    <div class="container">
        <a href="acceuil.html">Retour à l'accueil</a>
    </div>
</body>
</html>
