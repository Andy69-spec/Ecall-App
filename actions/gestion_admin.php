<?php
session_start();
require_once('../config/connexion.php');

if (!isset($_SESSION['role_session']) || $_SESSION['role_session'] !== 'admin') {
    die("Action non autorisée.");
}

$action_demandee = $_POST['action_type'] ?? $_GET['action'] ?? '';

if ($action_demandee === 'ajouter') {
    $nom_complet = $_POST['nom_complet_saisi'];
    $poste = $_POST['poste_saisi'];
    $email = $_POST['email_saisi'];
    $mot_de_passe = $_POST['mdp_saisi'];
    $role = $_POST['role_choisi'];

    $requete_sql = "INSERT INTO utilisateurs (nom_complet, poste, email, mot_de_passe, role_utilisateur) 
                    VALUES (:nom, :poste, :email, :mdp, :role)";
    
    $preparation = $ma_connexion->prepare($requete_sql);
    
    $resultat = $preparation->execute([
        'nom'   => $nom_complet,
        'poste' => $poste,
        'email' => $email,
        'mdp'   => $mot_de_passe,
        'role'  => $role
    ]);

    if ($resultat) {
        header("Location: ../admin/index.php?message=utilisateur_ajoute");
    } else {
        echo "Une erreur est survenue lors de l'insertion.";
    }
    exit();

} elseif ($action_demandee === 'supprimer') {
    $id_cible = $_GET['id'];

    if ($id_cible == $_SESSION['id_session']) {
        header("Location: ../admin/index.php?erreur=auto_suppression");
        exit();
    }

    $suppression = $ma_connexion->prepare("DELETE FROM utilisateurs WHERE id_utilisateur = :id");
    $suppression->execute(['id' => $id_cible]);

    header("Location: ../admin/index.php?message=suppression_reussie");
    exit();
}
?>