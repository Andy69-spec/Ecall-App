<?php
session_start();
require_once('../config/connexion.php');

if (!isset($_SESSION['role_session']) || $_SESSION['role_session'] !== 'agent') {
    header("Location: ../login.php");
    exit();
}

$id_utilisateur = $_SESSION['id_session'];
$requete = $ma_connexion->prepare("SELECT * FROM utilisateurs WHERE id_utilisateur = :id");
$requete->execute(['id' => $id_utilisateur]);
$mon_profil = $requete->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>E-Call - Mon Profil</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { margin: 0; display: flex; background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .barre_laterale_agent { width: 260px; background-color: #001f3f; color: white; height: 100vh; position: fixed; }
        .contenu_principal { margin-left: 260px; padding: 40px; width: 100%; }
        .panneau_profil { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); max-width: 600px; }
        .champ_maj { width: 100%; padding: 12px; margin: 10px 0 20px 0; border: 1px solid #ddd; border-radius: 8px; }
    </style>
</head>
<body>

    <div class="barre_laterale_agent">
        <div style="padding: 25px; text-align: center; background: #00152b;">
            <h3 style="color: #008080;">E-CALL</h3>
        </div>
        <div style="padding: 15px;">
            <a href="index.php" style="display:block; padding:12px; color:white; text-decoration:none;"><i class="fas fa-home"></i> Accueil</a>
            <a href="gestion_agent.php" style="display:block; padding:12px; color:white; text-decoration:none; background:#008080; border-radius:8px;"><i class="fas fa-user-edit"></i> Mon Profil</a>
        </div>
    </div>

    <div class="contenu_principal">
        <h1 style="color: #001f3f;">Paramètres du compte</h1>

        <div class="panneau_profil">
            <form action="../actions/gestion_agent.php" method="POST">
                <input type="hidden" name="action_type" value="modifier">
                
                <label>Nom Complet :</label>
                <input type="text" name="nouveau_nom" class="champ_maj" value="<?php echo htmlspecialchars($mon_profil['nom_complet']); ?>" required>

                <label>Email professionnel :</label>
                <input type="email" name="nouvel_email" class="champ_maj" value="<?php echo htmlspecialchars($mon_profil['email']); ?>" required>

                <label>Changer le mot de passe :</label>
                <input type="password" name="nouveau_mdp" class="champ_maj" placeholder="Laissez vide pour ne pas changer">

                <button type="submit" class="bouton_validation">Mettre à jour mon profil</button>
            </form>
            
            <hr style="margin: 30px 0; border: 0.5px solid #eee;">
            
            <form action="../actions/gestion_agent.php" method="POST" onsubmit="return confirm('Attention : Cette action est irréversible !');">
                <input type="hidden" name="action_type" value="supprimer">
                <button type="submit" style="background: none; border: 1px solid #ff4d4d; color: #ff4d4d; padding: 10px; border-radius: 8px; cursor: pointer; width: 100%;">Supprimer mon compte définitivement</button>
            </form>
        </div>
    </div>

</body>
</html>