<?php
session_start();
require_once('../config/connexion.php');

// --- CORRECTION : Vérification de la bonne clé de session ---
if (!isset($_SESSION['admin_role']) || $_SESSION['admin_role'] !== 'admin') {
    exit("Accès refusé");
}

try {
    $requete_stats = $ma_connexion->query("
        SELECT 
            SUM(CASE WHEN LOWER(statut_appel) LIKE 'en%cours' THEN 1 ELSE 0 END) as total_en_cours,
            SUM(CASE WHEN LOWER(statut_appel) LIKE 'termin%' THEN 1 ELSE 0 END) as total_termines
        FROM appels
    ");
    $statistiques_appels = $requete_stats->fetch(PDO::FETCH_ASSOC);

    $requete_historique = $ma_connexion->query("
        SELECT a.*, 
               u1.nom_complet as nom_client,
               u2.nom_complet as nom_agent
        FROM appels a 
        JOIN utilisateurs u1 ON a.id_client = u1.id_utilisateur 
        LEFT JOIN utilisateurs u2 ON a.id_agent = u2.id_utilisateur
        ORDER BY a.date_appel DESC
        LIMIT 30
    ");
    $liste_tous_appels = $requete_historique->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $erreur_sql) {
    die("Erreur SQL");
}
?>

<div id="donnees_compteurs_admin" 
     data-en-cours="<?php echo $statistiques_appels['total_en_cours'] ?? 0; ?>" 
     data-termines="<?php echo $statistiques_appels['total_termines'] ?? 0; ?>" 
     style="display:none;">
</div>

<!-- On ne garde que le <tbody> pour l'injection AJAX -->
<table class="tableau_donnees_utilisateurs">
    <tbody id="corps_tableau_flux_admin">
        <?php foreach($liste_tous_appels as $donnees_ligne): 
            $statut_en_minuscule = strtolower($donnees_ligne['statut_appel']);
            $verif_en_cours = (strpos($statut_en_minuscule, 'en') !== false);
        ?>
        <tr>
            <!-- Colonne 1 : Date -->
            <td><?php echo date('d/m/Y H:i', strtotime($donnees_ligne['date_appel'])); ?></td>
            
            <!-- Colonne 2 : Client -->
            <td><strong><?php echo htmlspecialchars($donnees_ligne['nom_client']); ?></strong></td>
            
            <!-- Colonne 3 : Agent -->
            <td><?php echo htmlspecialchars($donnees_ligne['nom_agent'] ?? 'En attente...'); ?></td>
            
            <!-- Colonne 4 : Statut -->
            <td>
                <span class="badge_appel <?php echo ($verif_en_cours) ? 'badge_en_cours' : 'badge_termine'; ?>">
                    <?php echo htmlspecialchars($donnees_ligne['statut_appel']); ?>
                </span>
            </td>
            
            <!-- Colonne 5 : Action (Important pour l'alignement avec le THEAD de l'index) -->
            <td style="text-align:center;">
                <button class="bouton_action_crud bouton_voir" onclick='voirDetailsAppel(<?php echo json_encode($donnees_ligne); ?>)'>
                    <i class="fas fa-search-plus"></i>
                </button>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>