<?php
session_start();
require_once('../config/connexion.php');

// Sécurité Admin
if (!isset($_SESSION['role_session']) || $_SESSION['role_session'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>E-Call Admin - Supervision Appels</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { margin: 0; display: flex; background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .barre_laterale_admin { width: 280px; background-color: #001f3f; color: white; height: 100vh; position: fixed; }
        .contenu_admin { margin-left: 280px; padding: 40px; width: calc(100% - 280px); }
        .panneau_supervision { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .ligne_appel { display: flex; align-items: center; justify-content: space-between; padding: 15px; border-bottom: 1px solid #eee; }
        .indicateur_direct { color: #b22222; animation: clignote 1.5s infinite; font-weight: bold; }
        @keyframes clignote { 50% { opacity: 0; } }
    </style>
</head>
<body>

    <div class="barre_laterale_admin">
        <div style="padding: 30px; text-align: center; background: #00152b; border-bottom: 3px solid #008080;">
            <h2 style="margin: 0;">E-CALL <span style="color: #008080;">ADMIN</span></h2>
        </div>
        <div style="padding: 20px;">
            <a href="index.php" class="lien_nav"><i class="fas fa-tachometer-alt"></i> Dashboard Global</a>
            <a href="supervision.php" class="lien_nav actif"><i class="fas fa-headset"></i> Supervision Appels</a>
            <a href="facturation.php" class="lien_nav"><i class="fas fa-file-invoice-dollar"></i> Facturation Clients</a>
            <a href="../actions/deconnexion.php" class="lien_nav" style="margin-top:50px; background:#b22222; color:white;"><i class="fas fa-power-off"></i> Déconnexion</a>
        </div>
    </div>

    <div class="contenu_admin">
        <h1 style="color: #001f3f;">Supervision des Appels en Temps Réel</h1>
        
        <div class="panneau_supervision">
            <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                <div style="background: #eef2f3; padding: 15px; border-radius: 10px; flex: 1; text-align: center;">
                    <h4 style="margin: 0;">Appels Actifs</h4>
                    <p style="font-size: 24px; font-weight: bold; color: #b22222;">3</p>
                </div>
                <div style="background: #eef2f3; padding: 15px; border-radius: 10px; flex: 1; text-align: center;">
                    <h4 style="margin: 0;">Agents Libres</h4>
                    <p style="font-size: 24px; font-weight: bold; color: #008080;">8</p>
                </div>
            </div>

            <div class="ligne_appel">
                <div>
                    <span class="indicateur_direct">● LIVE</span>
                    <strong> Agent : Marc Ravalo</strong> ↔ Client : #982
                </div>
                <div>Durée : 04:12</div>
                <button style="background: #001f3f; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer;">Écouter</button>
            </div>

            <div class="ligne_appel">
                <div>
                    <span class="indicateur_direct">● LIVE</span>
                    <strong> Agent : Lucie Faniry</strong> ↔ Client : #104
                </div>
                <div>Durée : 01:45</div>
                <button style="background: #001f3f; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer;">Écouter</button>
            </div>
        </div>
    </div>

</body>
</html>