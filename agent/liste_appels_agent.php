<?php
session_start();
require_once('../config/connexion.php');

// Protection : seul l'agent peut accéder
if (!isset($_SESSION['role_session']) || $_SESSION['role_session'] !== 'agent') {
    header("Location: ../login_agent.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Appels - Agent</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; margin: 0; display: flex; }
        .barre_laterale { width: 250px; background-color: #001f3f; height: 100vh; color: white; padding: 20px; position: fixed; }
        .contenu_principal { margin-left: 290px; padding: 30px; width: 100%; }
        .tableau_appels { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #008080; color: white; }
        .badge { padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold; }
        .en_cours { background-color: #ffc107; color: #856404; }
        .termine { background-color: #28a745; color: white; }
    </style>
</head>
<body>

<div class="barre_laterale">
    <h2>E-Call Agent</h2>
    <a href="index.php" style="color:white; display:block; padding:10px;">Tableau de bord</a>
    <a href="liste_appels_agent.php" style="color:#008080; display:block; padding:10px; font-weight:bold;">Appels</a>
</div>

<div class="contenu_principal">
    <h1>Flux des appels entrants</h1>
    <div id="zone_table_appels">
        <!-- Le tableau sera chargé ici par AJAX -->
        <p>Chargement des appels...</p>
    </div>
</div>

<script>
    function chargerAppels() {
        fetch('flux_appels.php')
            .then(reponse => reponse.text())
            .then(html => {
                document.getElementById('zone_table_appels').innerHTML = html;
            });
    }

    // Rafraîchissement automatique toutes les 3 secondes pour le "temps réel"
    setInterval(chargerAppels, 3000);
    chargerAppels(); // Premier chargement
</script>

</body>
</html>