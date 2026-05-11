<?php
session_start();
require_once('../config/connexion.php');

/**
 * VÉRIFICATION DE LA SESSION
 * L'agent doit être connecté pour voir le flux.
 */
if (!isset($_SESSION['agent_id'])) {
    echo "<tr><td colspan='5' style='text-align:center; color:red;'>Session expirée. Veuillez vous reconnecter.</td></tr>";
    exit();
}

$identifiant_agent_actuel = $_SESSION['agent_id'];

try {
    /**
     * REQUÊTE SQL : 
     * On récupère les appels qui sont soit :
     * 1. Libres (id_agent est NULL et statut 'En attente')
     * 2. Déjà assignés à l'agent connecté (statut 'En cours')
     */
    $requete_flux_appels = $ma_connexion->prepare("
        SELECT 
            a.id_appel, 
            a.numero_source, 
            a.statut_appel, 
            a.date_appel, 
            u.nom_complet AS nom_client
        FROM appels a
        LEFT JOIN utilisateurs u ON a.id_client = u.id_utilisateur
        WHERE (a.id_agent IS NULL AND a.statut_appel = 'En attente')
           OR (a.id_agent = ? AND a.statut_appel = 'En cours')
        ORDER BY a.date_appel DESC
    ");
    
    $requete_flux_appels->execute([$identifiant_agent_actuel]);
    $liste_appels = $requete_flux_appels->fetchAll(PDO::FETCH_ASSOC);

    if (count($liste_appels) > 0) {
        foreach ($liste_appels as $donnees_appel) {
            $id_appel = $donnees_appel['id_appel'];
            $nom_du_client = htmlspecialchars($donnees_appel['nom_client'] ?? 'Client Inconnu');
            $numero_appelant = htmlspecialchars($donnees_appel['numero_source']);
            $statut = $donnees_appel['statut_appel'];
            $heure_appel = date('H:i:s', strtotime($donnees_appel['date_appel']));

            // Détermination de la couleur du badge selon le statut
            $couleur_badge = ($statut === 'En attente') ? '#b22222' : '#28a745';
            
            echo "<tr>";
            echo "<td><strong>" . $nom_du_client . "</strong><br><small>" . $numero_appelant . "</small></td>";
            echo "<td>" . $heure_appel . "</td>";
            echo "<td><span style='background: " . $couleur_badge . "; color: white; padding: 4px 8px; border-radius: 4px; font-size: 11px;'>" . strtoupper($statut) . "</span></td>";
            echo "<td style='text-align:right;'>";
            
            if ($statut === 'En attente') {
                echo "<button onclick='decrocherAppel(" . $id_appel . ")' style='background: #008080; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer;'>";
                echo "<i class='fas fa-phone-alt'></i> Répondre";
                echo "</button>";
            } else {
                echo "<button style='background: #333; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer;'>";
                echo "<i class='fas fa-headset'></i> En ligne";
                echo "</button>";
            }
            
            echo "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4' style='text-align:center; padding: 20px; color: #666;'>Aucun appel entrant pour le moment.</td></tr>";
    }

} catch (PDOException $erreur_sql) {
    echo "<tr><td colspan='4' style='text-align:center; color:red;'>Erreur SQL : " . $erreur_sql->getMessage() . "</td></tr>";
}
?>