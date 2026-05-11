<?php
// On démarre la session au cas où l'utilisateur est déjà connecté
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Call - Accueil</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <div class="entete">
        <h1>SOCIÉTÉ E-CALL CENTER</h1>
    </div>

    <div class="conteneur_principal">
        <div style="text-align: center;">
            <h2>Bienvenue sur l'interface de gestion E-Call</h2>
            
            <?php 
                    if(isset($_SESSION['nom_session'])) {
                echo "<p style='color: #008080;'>Heureux de vous revoir, " . htmlspecialchars($_SESSION['nom_session']) . " !</p>";
            } else {
                echo "<p>Veuillez sélectionner une action pour continuer.</p>";
            }
            ?>
            
            <hr style="border: 1px solid #c0c0c0; margin: 20px 0;">

            <div style="display: flex; justify-content: center; gap: 20px; margin-top: 30px;">
                <a href="inscription.php" class="bouton_validation" style="text-decoration: none; background-color: #008080;">
                    S'inscrire (Client)
                </a>

                <a href="login.php?type=client" class="bouton_validation" style="text-decoration: none; background-color: #001f3f;">
                    Se Connecter
                </a>
            </div>

            <p style="margin-top: 40px; font-size: 14px; color: #666;">
                <i>Note : Pour l'accès Administration ou Agent, veuillez modifier manuellement l'URL.</i>
            </p>
        </div>
    </div>

</body>
</html>