<?php
// Inclure la connexion à la base de données
require_once 'db.php';

// Variable pour les résultats (vide au départ)
$offres = [];

// Vérification si le formulaire est soumis via AJAX
if (isset($_GET['Domain'], $_GET['location'])) {
    // Récupérer les paramètres de recherche
    $domain = $_GET['Domain'];
    $location = $_GET['location'];

    // Si "Autre" est sélectionné, ajouter le secteur personnalisé
    if ($domain === "Autre" && isset($_GET['autreSecteur'])) {
        $domain = $_GET['autreSecteur'];
    }

    // Requête SQL pour récupérer les offres selon les critères
    $sql = "SELECT * FROM offres WHERE secteurActivite LIKE :domain AND ville LIKE :location";
    
    try {
        // Préparation de la requête
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':domain', '%' . $domain . '%');
        $stmt->bindValue(':location', '%' . $location . '%');
        
        // Exécution de la requête
        $stmt->execute();
        
        // Récupérer les résultats
        $offres = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }

    // Afficher les résultats au format JSON (utilisé par AJAX)
    echo json_encode($offres);
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche des Offres</title>
    <style>
        body, html {
            overflow-y: auto;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #e0f7fa; /* Bleu doux */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
            position: relative;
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

        /* Form Container */
        form {
            width: 100%;
            max-width: 500px;
            background: rgba(255, 251, 236, 0.1); /* Fond transparent */
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            padding: 30px 40px;
            transition: box-shadow 0.3s ease-in-out;
            z-index: 2; /* Au-dessus du texte */
            position: relative;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #255b7a; /* Bleu vif */
        }
        label {
            font-size: 14px;
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            color: #555;
        }
        input, select {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border 0.3s ease-in-out;
        }
        input:focus, select:focus {
            border: 1px solid #0277bd;
            outline: none;
            box-shadow: 0 0 5px rgba(2, 119, 189, 0.3);
        }
        /* Submit Button */
        input[type="submit"] {
            background: #525d64;
            color: #fff;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            padding: 12px;
            cursor: pointer;
            transition: background 0.3s ease-in-out, transform 0.2s ease;
            display: block; /* Centrer le bouton */
            filter: drop-shadow(0 0 10px #aea986);
            margin: 0 auto;
        }
        input[type="submit"]:hover {
            background: #01579b;
            transform: scale(1.05);
        }
        .error {
            color: red;
            font-size: 13px;
            margin-top: -10px;
            margin-bottom: 10px;
        }
        /* Résultats de stage */
        .result-item {
            background-color: rgba(255, 255, 255, 0.8); /* Fond léger */
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .result-item h3 {
            color: #000; /* Titre en noir */
        }

        .result-item p {
            color: #000; /* Texte des détails en noir */
        }

        /* Responsive Design */
        @media (max-width: 600px) {
            form {
                padding: 20px 25px;
            }

            input {
                padding: 10px;
                font-size: 13px;
            }

            input[type="submit"] {
                font-size: 15px;
            }
        } 
        .result-item {
            border: 1px solid #ddd;
            margin: 10px;
            padding: 10px;
        }
        .hidden {
            display: none;
        }
        /* Style pour le container du champ "Autre" */
#autreSecteurContainer {
    margin-top: 10px; /* Espacement au-dessus du champ */
    display: none; /* Caché par défaut */
}

/* Style du champ de saisie */
#autreSecteur {
    width: 100%; /* Prend toute la largeur du conteneur */
    padding: 8px; /* Espacement interne */
    font-size: 14px; /* Taille de la police */
    border: 1px solid #ccc; /* Bordure légère */
    border-radius: 4px; /* Coins arrondis */
    box-sizing: border-box; /* Inclut les bordures et le padding dans la largeur totale */
}

/* Affichage du champ lorsque "Autre" est sélectionné */
#autreSecteurContainer:not(.hidden) {
    display: block; /* Affiche le champ */
}
    </style>
</head>
<body>

    <!-- Formulaire de recherche -->
    <form id="searchForm">
        <h2>Rechercher des Offres</h2>

        <label for="Domain">Secteur d'activité :</label>
        <select id="Domain" name="Domain" required>
            <option value="">Sélectionnez votre secteur d'activité</option>
            <option value="Informatique">Informatique</option>
            <option value="Finance">Finance</option>
            <option value="Commerce">Commerce</option>
            <option value="Industrie">Industrie</option>
            <option value="Autre">Autre</option>
        </select>

        <!-- Champ à afficher si "Autre" est sélectionné -->
        <div id="autreSecteurContainer" class="hidden">
            <input type="text" id="autreSecteur" name="autreSecteur" placeholder="Entrez votre secteur d'activité">
        </div>

        <label for="location">Ville :</label>
        <select id="location" name="location" required>
            <option value="">Sélectionnez la ville</option>
            <option value="Mahdia">Mahdia</option>
            <option value="Sousse">Sousse</option>
            <option value="Monastir">Monastir</option>
        </select>

        <input type="submit" value="Rechercher">
    </form>

    <!-- Zone d'affichage des résultats -->
    <div id="results"></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Quand le formulaire est soumis
        $('#searchForm').on('submit', function(e) {
            e.preventDefault();  // Empêche la soumission traditionnelle

            // Récupérer les valeurs des champs
            var domain = $('#Domain').val();
            var location = $('#location').val();
            var autreSecteur = $('#autreSecteur').val();

            // Si "Autre" est sélectionné, ajouter le secteur personnalisé
            if (domain === "Autre" && autreSecteur !== "") {
                domain = autreSecteur;
            }

            // Appeler le fichier PHP pour la recherche avec AJAX
            $.ajax({
                url: 'recherche.php',  // URL vers laquelle la requête est envoyée
                type: 'GET',
                data: {
                    Domain: domain,
                    location: location,
                    autreSecteur: autreSecteur  // Ajouter le secteur personnalisé
                },
                success: function(response) {
                    // Convertir la réponse JSON en tableau PHP
                    var offres = JSON.parse(response);

                    // Réinitialiser les résultats affichés
                    $('#results').html('');

                    // Vérifier si des résultats ont été trouvés
                    if (offres.length > 0) {
                        offres.forEach(function(offre) {
                            // Créer un élément de résultat pour chaque offre
                            var resultHTML = `
                                <div class="result-item">
                                    <h3>${offre.titre}</h3>
                                    <p><strong>Entreprise:</strong> ${offre.nomEntreprise}</p>
                                    <p><strong>Lieu:</strong> ${offre.ville}</p>
                                    <p>${offre.description}</p>
                                </div>
                            `;
                            $('#results').append(resultHTML);  // Ajouter l'élément à la section des résultats
                        });
                    } else {
                        // Si aucune offre n'est trouvée
                        $('#results').html('<p>Aucune offre trouvée pour ces critères.</p>');
                    }
                },
                error: function() {
                    $('#results').html('<p>Une erreur est survenue. Veuillez réessayer.</p>');
                }
            });
        });

        // Gestion de l'affichage du champ "Autre" pour le secteur
        $('#Domain').on('change', function() {
            if ($(this).val() === "Autre") {
                $('#autreSecteurContainer').removeClass('hidden');
            } else {
                $('#autreSecteurContainer').addClass('hidden');
            }
        });
    </script>

</body>
</html>
