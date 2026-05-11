<?php
session_start();
require_once('../config/connexion.php');

require '../libs/phpmailer/src/Exception.php';
require '../libs/phpmailer/src/PHPMailer.php';
require '../libs/phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function envoyer_alerte_connexion_universelle($courriel_utilisateur, $nom_utilisateur) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; 
        $mail->SMTPAuth   = true;
        $mail->Username   = 'andyheriniavo@gmail.com'; 
        $mail->Password   = 'bljfzdjrreiwtceg'; 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('andyheriniavo@gmail.com', 'E-Call Security');
        $mail->addAddress($courriel_utilisateur, $nom_utilisateur);

        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        $mail->Subject = 'Alerte de sécurité : Nouvelle connexion à votre compte E-Call';
        
        $date_actuelle = date('d/m/Y');
        $heure_actuelle = date('H:i');

        $mail->Body = "
        <div style='font-family: sans-serif; max-width: 600px; margin: auto; border: 1px solid #eee; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1);'>
            <div style='background-color: #001f3f; color: #ffffff; padding: 20px; text-align: center;'>
                <h1 style='margin: 0; font-size: 24px;'>E-CALL</h1>
            </div>
            <div style='padding: 30px; color: #333; line-height: 1.6;'>
                <h2 style='color: #008080;'>Bonjour $nom_utilisateur,</h2>
                <p>Une nouvelle connexion a été détectée sur votre compte client <strong>E-Call</strong>.</p>
                <div style='background-color: #f9f9f9; padding: 15px; border-radius: 8px; margin: 20px 0;'>
                    <p style='margin: 5px 0;'><strong>Date :</strong> $date_actuelle</p>
                    <p style='margin: 5px 0;'><strong>Heure :</strong> $heure_actuelle</p>
                    <p style='margin: 5px 0;'><strong>Identifiant :</strong> $courriel_utilisateur</p>
                </div>
                <p>Si vous êtes à l'origine de cette action, vous pouvez ignorer cet email.</p>
            </div>
        </div>";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_saisi = $_POST['email_connexion'];
    $mot_de_passe_saisi = $_POST['mdp_connexion'];
    $role_formulaire = $_POST['type_utilisateur']; 

    $page_redirection = '../login_client.php';
    if ($role_formulaire === 'admin') {
        $page_redirection = '../login_admin.php';
    } elseif ($role_formulaire === 'agent') {
        $page_redirection = '../login_agent.php';
    }

    try {
        $requete_utilisateur = $ma_connexion->prepare("
            SELECT * FROM utilisateurs 
            WHERE email = :email 
            AND role_utilisateur = :role
        ");
        
        $requete_utilisateur->execute([
            'email' => $email_saisi,
            'role'  => $role_formulaire
        ]);

        $utilisateur_trouve = $requete_utilisateur->fetch(PDO::FETCH_ASSOC);

        if ($utilisateur_trouve) {
            
            // Note : Il est recommandé d'utiliser password_verify si vos mots de passe sont hachés
            if ($utilisateur_trouve['mot_de_passe'] === $mot_de_passe_saisi) {
                
                session_regenerate_id();
                $role_reel = strtolower(trim($utilisateur_trouve['role_utilisateur']));

                // --- ATTRIBUTION DES SESSIONS AVEC PRÉFIXES UNIQUES ---
                
                if ($role_reel === 'admin') {
                    $_SESSION['admin_id'] = $utilisateur_trouve['id_utilisateur'];
                    $_SESSION['admin_nom'] = $utilisateur_trouve['nom_complet'];
                    $_SESSION['admin_role'] = 'admin';
                    header("Location: ../admin/index.php");
                } 
                elseif ($role_reel === 'agent') {
                    $_SESSION['agent_id'] = $utilisateur_trouve['id_utilisateur'];
                    $_SESSION['agent_nom'] = $utilisateur_trouve['nom_complet'];
                    $_SESSION['agent_role'] = 'agent';
                    header("Location: ../agent/index.php");
                }
                elseif ($role_reel === 'client') {
                    $_SESSION['client_id'] = $utilisateur_trouve['id_utilisateur'];
                    $_SESSION['client_nom'] = $utilisateur_trouve['nom_complet'];
                    $_SESSION['client_role'] = 'client';
                    
                    envoyer_alerte_connexion_universelle($email_saisi, $utilisateur_trouve['nom_complet']);
                    header("Location: ../client/index.php");
                }
                exit();
            } else {
                header("Location: $page_redirection?erreur=mdp_incorrect");
                exit();
            }
        } else {
            header("Location: $page_redirection?erreur=compte_inexistant");
            exit();
        }

    } catch (PDOException $erreur_sql) {
        die("Erreur critique de base de données : " . $erreur_sql->getMessage());
    }
} else {
    header("Location: ../login_client.php");
    exit();
}