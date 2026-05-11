<?php
session_start();
require_once('../config/connexion.php');

// Importation des classes PHPMailer pour l'envoi d'email universel
require '../libs/phpmailer/src/Exception.php';
require '../libs/phpmailer/src/PHPMailer.php';
require '../libs/phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// On vérifie que les données arrivent bien en POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Récupération des données du formulaire
    $nom_client = $_POST['nom_complet_client'];
    $email_nouveau = $_POST['email_client'];
    $tel_nouveau = $_POST['telephone_client'];
    $mdp_nouveau = $_POST['mdp_client'];
    $confirmation = $_POST['confirmation_mdp'];

    // 1. Vérification : les mots de passe sont-ils identiques ?
    if ($mdp_nouveau !== $confirmation) {
        header("Location: ../inscription.php?erreur=mdp_different");
        exit();
    }

    try {
        // 2. Vérification : l'email est-il déjà pris ?
        $requete_verif = $ma_connexion->prepare("SELECT id_utilisateur FROM utilisateurs WHERE email = :email");
        $requete_verif->execute(['email' => $email_nouveau]);
        
        if ($requete_verif->rowCount() > 0) {
            // L'email existe déjà
            header("Location: ../inscription.php?erreur=email_existant");
            exit();
        }

        // 3. Insertion du nouveau client dans la base de données
        // Note : On définit 'client' comme rôle par défaut pour le Jour 2
        $sql_insertion = "INSERT INTO utilisateurs (nom_complet, email, mot_de_passe, role_utilisateur, poste) 
                          VALUES (:nom, :email, :mdp, 'client', 'Particulier')";
        
        $requete_finale = $ma_connexion->prepare($sql_insertion);
        $succes = $requete_finale->execute([
            'nom'   => $nom_client,
            'email' => $email_nouveau,
            'mdp'   => $mdp_nouveau // En production, utilisez password_hash()
        ]);

        if ($succes) {
            // 4. ENVOI DE L'EMAIL DE BIENVENUE (Aspect Universel)
            $mail = new PHPMailer(true);

            try {
                // Paramètres du serveur SMTP
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'andyheriniavo@gmail.com'; // Ton compte moteur
                $mail->Password   = 'bljfzdjrreiwtceg'; // Ton code d'application Google
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                // Destinataires
                $mail->setFrom('andyheriniavo@gmail.com', 'E-Call Center');
                $mail->addAddress($email_nouveau, $nom_client); // Envoi à l'adresse que le client vient de créer

                // Contenu de l'email
                $mail->isHTML(true);
                $mail->CharSet = 'UTF-8';
                $mail->Subject = 'Bienvenue chez E-Call - Votre inscription est validée';
                
                // Design de l'email (HTML pour une meilleure note au Jour 2)
                $mail->Body = "
                <div style='font-family: sans-serif; background-color: #f0f2f5; padding: 20px;'>
                    <div style='max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 15px; border-top: 5px solid #008080;'>
                        <h1 style='color: #001f3f;'>Bienvenue sur E-Call, $nom_client !</h1>
                        <p>Votre compte a été créé avec succès sur notre plateforme.</p>
                        <p>Vous pouvez désormais vous connecter avec votre email : <strong>$email_nouveau</strong></p>
                        <p>Nous sommes heureux de vous accompagner dans vos besoins de communication.</p>
                        <br>
                        <p>Cordialement,<br><strong>L'équipe E-Call</strong></p>
                    </div>
                </div>";

                $mail->send();
            } catch (Exception $e) {
                // On ne bloque pas l'inscription si l'email échoue, mais on pourrait loguer l'erreur
            }

            // Redirection finale vers le login
            header("Location: ../login_client.php?inscription=succes");
            exit();
        }

    } catch (PDOException $erreur_sql) {
        // En cas d'erreur de base de données
        die("Erreur lors de l'inscription : " . $erreur_sql->getMessage());
    }
} else {
    // Si quelqu'un tente d'accéder au fichier directement sans le formulaire
    header("Location: ../inscription.php");
    exit();
}
?>