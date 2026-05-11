<?php
session_start();
require_once('../config/connexion.php');

header('Content-Type: application/json');

$id_client = $_SESSION['client_id'] ?? $_SESSION['id_utilisateur'] ?? null;
$action = $_POST['action'] ?? null;

if ($id_client && $action) {
    try {
        if ($action === 'creer_appel') {
            // On récupère un agent disponible (premier trouvé pour l'exemple)
            $res = $ma_connexion->query("SELECT id_utilisateur FROM utilisateurs LIMIT 1");
            $agent = $res->fetch(PDO::FETCH_ASSOC);
            $id_agent = $agent ? $agent['id_utilisateur'] : null;

            // Insertion réaliste : On force le statut à 'En cours'
            // On respecte la structure : date_appel, duree_appel, type_appel, statut_appel
            $sql = "INSERT INTO appels (id_client, id_agent, date_appel, duree_appel, type_appel, statut_appel) 
                    VALUES (?, ?, NOW(), '00:00', 'Sortant', 'En cours')";
            
            $stmt = $ma_connexion->prepare($sql);
            if ($stmt->execute([$id_client, $id_agent])) {
                echo json_encode(['succes' => true, 'id_appel' => $ma_connexion->lastInsertId()]);
            }
        } 
        elseif ($action === 'finaliser_appel') {
            $duree = $_POST['duree_appel_form'] ?? '00:00';

            // Mise à jour : passage de 'En cours' à 'Terminé'
            $sql = "UPDATE appels 
                    SET statut_appel = 'Terminé', duree_appel = ? 
                    WHERE id_client = ? AND statut_appel = 'En cours' 
                    ORDER BY id_appel DESC LIMIT 1";
            
            $stmt = $ma_connexion->prepare($sql);
            $stmt->execute([$duree, $id_client]);
            echo json_encode(['succes' => true]);
        }
    } catch (PDOException $e) {
        echo json_encode(['succes' => false, 'erreur' => $e->getMessage()]);
    }
} else {
    echo json_encode(['succes' => false, 'erreur' => 'Session ou action manquante']);
}