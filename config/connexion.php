<?php
/**
 * Fichier de connexion à la base de données ecall_db via PDO
 */
$nom_du_serveur = "localhost";
$base_de_donnees = "ecall_db";
$utilisateur_root = "root";
$mot_de_passe_root = "";

try {
    $ma_connexion = new PDO("mysql:host=$nom_du_serveur;dbname=$base_de_donnees;charset=utf8", $utilisateur_root, $mot_de_passe_root);
    // Configuration des erreurs pour le développement du stage
    $ma_connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $erreur_de_connexion) {
    // En cas d'erreur de connexion à la base
    die("Echec de la connexion à la base de données : " . $erreur_de_connexion->getMessage());
}
?>