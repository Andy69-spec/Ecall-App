<?php
session_start();
require_once('../config/connexion.php');

if (!isset($_SESSION['id_session'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type_action = $_POST['action_type'];

    // CAS 1 : L'AGENT MODIFIE SON PROPRE PROFIL
    if ($type_action === 'modifier') {
        $id_agent = $_SESSION['id_session'];
        $nom = $_POST['nouveau_nom'];
        $email = $_POST['nouvel_email'];
        $mdp = $_POST['nouveau_mdp'];

        if (!empty($mdp)) {
            $sql = "UPDATE utilisateurs SET nom_complet = :nom, email = :email, mot_de_passe = :mdp WHERE id_utilisateur = :id";
            $params = ['nom' => $nom, 'email' => $email, 'mdp' => $mdp, 'id' => $id_agent];
        } else {
            $sql = "UPDATE utilisateurs SET nom_complet = :nom, email = :email WHERE id_utilisateur = :id";
            $params = ['nom' => $nom, 'email' => $email, 'id' => $id_agent];
        }

        $requete = $ma_connexion->prepare($sql);
        $requete->execute($params);
        $_SESSION['nom_session'] = $nom;
        header("Location: ../agent/gestion_agent.php?succes=1");
    }

    // CAS 2 : L'ADMIN SUPPRIME UN AGENT DEPUIS LA LISTE
    if ($type_action === 'supprimer_par_admin') {
        if ($_SESSION['role_session'] !== 'admin') exit("Accès refusé");
        
        $id_cible = $_POST['id_cible'];
        $requete = $ma_connexion->prepare("DELETE FROM utilisateurs WHERE id_utilisateur = :id");
        $requete->execute(['id' => $id_cible]);
        header("Location: ../admin/gestion_agent.php?supprime=1");
    }
    if ($type_action === 'supprimer') {
        $id_agent = $_SESSION['id_session'];
        $requete = $ma_connexion->prepare("DELETE FROM utilisateurs WHERE id_utilisateur = :id");
        $requete->execute(['id' => $id_agent]);
        session_destroy();
        header("Location: ../login.php?message=compte_supprime");
    }
}