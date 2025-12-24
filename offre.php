<?php
// Connexion à la base de données
require_once 'db.php';

// Vérifier si des paramètres de filtrage sont envoyés via GET
$domain = isset($_GET['Domain']) ? $_GET['Domain'] : '';
$location = isset($_GET['location']) ? $_GET['location'] : '';

// Construire la requête SQL en fonction des paramètres
$sqlSelect = "SELECT * FROM offres WHERE secteurActivite LIKE :domain AND ville LIKE :location";
$stmt = $pdo->prepare($sqlSelect);
$stmt->bindValue(':domain', '%' . $domain . '%');
$stmt->bindValue(':location', '%' . $location . '%');
$stmt->execute();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Offres de Stage</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .offers-list {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .offer-card {
            background-color: #fff;
            border: 2px solid #ddd;
            padding: 20px;
            width: 250px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }
        .offer-card:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        .offer-card h3 {
            color: #333;
            font-size: 18px;
            margin-bottom: 10px;
            font-weight: bold;
        }
        .offer-card p {
            color: #555;
            font-size: 14px;
            margin-bottom: 8px;
        }
        .offer-card .details {
            font-size: 12px;
            color: #777;
        }
        .no-offers {
            text-align: center;
            color: #f44336;
            font-size: 18px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Liste des Offres de Stage</h2>

        <div class="offers-list">
            <?php
            // Vérifier s'il y a des résultats
            if ($stmt->rowCount() > 0) {
                // Parcourir les résultats et les afficher dans des cartes
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<div class='offer-card'>
                            <h3>" . htmlspecialchars($row['titre']) . "</h3>
                            <p><strong>Entreprise:</strong> " . htmlspecialchars($row['nomEntreprise']) . "</p>
                            <p><strong>Secteur d'activité:</strong> " . htmlspecialchars($row['secteurActivite']) . "</p>
                            <p><strong>Autre activité:</strong> " . htmlspecialchars($row['autreSecteur']) . "</p>
                            <p><strong>Ville:</strong> " . htmlspecialchars($row['ville']) . "</p>
                            <p class='details'><strong>Dates:</strong> " . htmlspecialchars($row['dateDebut']) . " - " . htmlspecialchars($row['dateFin']) . "</p>
                            <p class='details'><strong>Description:</strong> " . nl2br(htmlspecialchars($row['description'])) . "</p>
                          </div>";
                }
            } else {
                echo "<p class='no-offers'>Aucune offre de stage trouvée.</p>";
            }
            ?>
        </div>
    </div>

    <div class="container">
        <a href="acceuil.html">Retour à l'accueil</a>
    </div>

</body>
</html>
