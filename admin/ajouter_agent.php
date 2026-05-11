<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once('../config/connexion.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $nom_complet_agent = $_POST['nom_agent'] ?? '';
    $email_agent = $_POST['email_agent'] ?? '';
    $mot_de_passe_agent = $_POST['mdp_agent'] ?? '';
    $role_utilisateur_agent = $_POST['role_agent'] ?? 'agent';
    $poste_agent = $_POST['poste_agent'] ?? '';

    try {

        $sql = "INSERT INTO utilisateurs (nom_complet, email, mot_de_passe, role_utilisateur, poste) 
                VALUES (:nom, :email, :mdp, :role, :poste)";
        
        $preparation = $ma_connexion->prepare($sql);
        $resultat = $preparation->execute([
            ':nom'   => $nom_complet_agent,
            ':email' => $email_agent,
            ':mdp'   => $mot_de_passe_agent,
            ':role'  => $role_utilisateur_agent,
            ':poste' => $poste_agent
        ]);

        if ($resultat) {
            echo "succes";
        } else {
            echo "Erreur lors de l'enregistrement de l'agent.";
        }

    } catch (PDOException $e) {
        echo "Erreur SQL : " . $e->getMessage();
    }
}
?>