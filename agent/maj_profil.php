<?php
session_start();
require_once('../config/connexion.php');

if (!isset($_SESSION['id_session'])) {
    exit("Accès refusé");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nouveau_nom = $_POST['nom_maj'];
    $nouvel_email = $_POST['email_maj'];
    $id_agent = $_SESSION['id_session'];

    $requete_maj = $ma_connexion->prepare("UPDATE utilisateurs SET nom_complet = :nom, email = :email WHERE id_utilisateur = :id");
    $requete_maj->execute([
        'nom' => $nouveau_nom,
        'email' => $nouvel_email,
        'id' => $id_agent
    ]);

    // Mise à jour de la session pour l'affichage immédiat
    $_SESSION['nom_session'] = $nouveau_nom;

    header("Location: index.php?profil_mis_a_jour=1");
}
?>