<?php
session_start();
require_once('../config/connexion.php'); 

/**
 * RÉPARATION DE LA SÉCURITÉ :
 * On vérifie 'client_id' au lieu de 'id_utilisateur_session' pour correspondre 
 * au nouveau système d'authentification.
 */
if (!isset($_SESSION['client_id'])) {
    header("Location: ../login_client.php");
    exit();
}

$identifiant_client_actuel = $_SESSION['client_id'];

try {
    /**
     * RÉCUPÉRATION DES APPELS :
     * On utilise 'ma_connexion' (votre variable de connexion).
     * On filtre par l'identifiant du client connecté.
     */
    $requete_historique_appels = $ma_connexion->prepare("
        SELECT a.*, u.nom_complet as nom_agent 
        FROM appels a 
        LEFT JOIN utilisateurs u ON a.id_agent = u.id_utilisateur 
        WHERE a.id_client = ? 
        ORDER BY a.date_appel DESC
    ");
    $requete_historique_appels->execute([$identifiant_client_actuel]);
    $liste_finale_appels = $requete_historique_appels->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $erreur_sql) {
    die("Erreur de base de données : " . $erreur_sql->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des Appels - E-CALL Center</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { margin: 0; display: flex; background-color: #f4f4f4; font-family: 'Segoe UI', sans-serif; }
        .barre_laterale { width: 250px; background-color: #001f3f; color: #c0c0c0; height: 100vh; position: fixed; display: flex; flex-direction: column; padding: 20px; }
        .barre_laterale h2 { color: #008080; text-align: center; border-bottom: 2px solid #c0c0c0; padding-bottom: 15px; }
        .menu_lien { color: #c0c0c0; text-decoration: none; padding: 15px; margin: 5px 0; border-radius: 5px; transition: 0.3s; display: flex; align-items: center; gap: 10px; }
        .menu_lien:hover, .menu_lien.actif { background-color: #008080; color: white; }
        
        .zone_principale { margin-left: 290px; padding: 30px; width: calc(100% - 320px); }
        .conteneur_tableau { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #f8f9fa; color: #001f3f; text-align: left; padding: 15px; border-bottom: 2px solid #dee2e6; }
        td { padding: 15px; border-bottom: 1px solid #eee; color: #333; }
        
        .badge { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .badge-termine { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        
        .aucun_appel { text-align: center; padding: 40px; color: #999; }
    </style>
</head>
<body>
    <div class="barre_laterale">
        <h2>E-CALL Center</h2>
        <a href="index.php" class="menu_lien"><i class="fas fa-th-large"></i> Tableau de bord</a>
        <a href="liste_appels.php" class="menu_lien actif"><i class="fas fa-history"></i> Historique des appels</a>
        
        <div style="margin-top: auto; padding-bottom: 20px;">
            <a href="../actions/deconnexion.php" class="menu_lien" style="background-color: #8b0000; color: white;">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>
    </div>

    <div class="zone_principale">
        <h1 style="color: #001f3f;">Historique de mes communications</h1>
        <p style="color: #666;">Consultez le détail et la durée de vos appels passés sur la plateforme.</p>
        
        <div class="conteneur_tableau">
            <table>
                <thead>
                    <tr>
                        <th><i class="far fa-calendar-alt"></i> Date & Heure</th>
                        <th><i class="fas fa-user-tie"></i> Agent</th>
                        <th><i class="far fa-clock"></i> Durée</th>
                        <th><i class="fas fa-info-circle"></i> Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($liste_finale_appels) > 0): ?>
                        <?php foreach ($liste_finale_appels as $donnees_appel): ?>
                        <tr>
                            <td><?php echo date('d/m/2026 H:i', strtotime($donnees_appel['date_appel'])); ?></td>
                            <td><?php echo htmlspecialchars($donnees_appel['nom_agent'] ?? 'Service Automatique'); ?></td>
                            <td><strong><?php echo htmlspecialchars($donnees_appel['duree_appel']); ?></strong></td>
                            <td>
                                <span class="badge badge-termine">
                                    <?php echo htmlspecialchars($donnees_appel['statut_appel']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="aucun_appel">
                                <i class="fas fa-phone-slash" style="font-size: 30px; margin-bottom: 10px; display: block;"></i>
                                Aucun appel n'a été trouvé dans votre historique.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>