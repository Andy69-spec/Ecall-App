<?php
session_start();

/**
 * RÉPARATION DU BUG DE SESSION :
 * On vérifie maintenant 'client_role' au lieu de 'role_session' pour correspondre 
 * à la nouvelle logique de authentification.php
 */
if (!isset($_SESSION['client_role']) || ($_SESSION['client_role'] !== 'client' && $_SESSION['client_role'] !== 'admin')) {
    header("Location: ../login_client.php");
    exit();
}

/**
 * RÉPARATION DES VARIABLES :
 * On utilise 'client_nom' défini lors de la connexion.
 */
$nom_utilisateur = htmlspecialchars($_SESSION['client_nom'] ?? 'Utilisateur');
$date_du_jour = date('d/m/2026');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Call Center - Portail Client Officiel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            display: flex;
            background-color: #f4f4f4;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .barre_laterale {
            width: 250px;
            background-color: #001f3f; 
            color: #c0c0c0; 
            height: 100vh;
            position: fixed;
            display: flex;
            flex-direction: column;
            padding: 20px;
        }

        .barre_laterale h2 {
            color: #008080; 
            text-align: center;
            border-bottom: 2px solid #c0c0c0;
            padding-bottom: 15px;
        }

        .menu_lien {
            color: #c0c0c0;
            text-decoration: none;
            padding: 15px;
            margin: 5px 0;
            border-radius: 5px;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .menu_lien:hover, .menu_lien.actif {
            background-color: #008080;
            color: white;
        }

        .zone_principale {
            margin-left: 290px;
            padding: 30px;
            width: calc(100% - 320px);
        }

        .entete_dashboard {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .grille_infos {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .carte_pub {
            background: linear-gradient(135deg, #001f3f, #008080);
            color: white;
            padding: 20px;
            border-radius: 15px;
            position: relative;
            overflow: hidden;
        }

        .carte_info {
            background: white;
            padding: 20px;
            border-radius: 10px;
            border-left: 5px solid #008080;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .zone_appel {
            text-align: center;
            background-color: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* --- INTERFACE AUDIO ET CHRONO --- */
        .avatar_appel {
            width: 80px;
            height: 80px;
            background-color: #c0c0c0;
            border-radius: 50%;
            margin-bottom: 15px;
            display: none;
            justify-content: center;
            align-items: center;
            font-size: 35px;
            color: white;
            border: 3px solid #008080;
        }

        .conteneur_ondes {
            display: none;
            align-items: center;
            justify-content: center;
            height: 50px;
            gap: 5px;
            margin: 15px 0;
        }

        .barre_onde {
            width: 6px;
            height: 15px;
            background-color: #008080;
            border-radius: 10px;
            animation: mouvement_onde 1.2s ease-in-out infinite;
        }

        .barre_onde:nth-child(2) { animation-delay: 0.2s; }
        .barre_onde:nth-child(3) { animation-delay: 0.4s; }
        .barre_onde:nth-child(4) { animation-delay: 0.6s; }
        .barre_onde:nth-child(5) { animation-delay: 0.8s; }

        @keyframes mouvement_onde {
            0%, 100% { height: 15px; }
            50% { height: 45px; background-color: #001f3f; }
        }

        .chronometre_affichage {
            font-size: 45px;
            font-weight: bold;
            color: #001f3f;
            margin: 10px 0;
            display: none;
            font-family: 'Courier New', Courier, monospace;
        }

        .commandes_appel {
            display: none;
            gap: 20px;
            margin-bottom: 30px;
            animation: apparition 0.5s ease-out;
        }

        @keyframes apparition {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .btn_commande {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            border: 1px solid #ddd;
            background-color: white;
            color: #001f3f;
            font-size: 20px;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .btn_commande:hover {
            background-color: #f0f0f0;
            border-color: #008080;
            color: #008080;
        }

        .btn_commande.actif {
            background-color: #008080;
            color: white;
            border-color: #001f3f;
        }

        .btn_commande.enregistrement_actif {
            background-color: #b22222;
            color: white;
            animation: clignotement 1s infinite;
        }

        @keyframes clignotement {
            50% { opacity: 0.6; }
        }

        .bouton_appel_geant {
            background-color: #008080;
            color: white;
            border: none;
            padding: 20px 50px;
            font-size: 20px;
            font-weight: bold;
            border-radius: 50px;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0,128,128,0.4);
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .bouton_raccrocher {
            background-color: #b22222 !important;
            box-shadow: 0 5px 15px rgba(178,34,34,0.4);
        }

        .badge_status {
            display: inline-block;
            padding: 5px 10px;
            background-color: #28a745;
            color: white;
            border-radius: 20px;
            font-size: 12px;
        }
    </style>
</head>
<body>

    <div class="barre_laterale">
        <h2>E-CALL Center</h2>
       
        <a href="index.php" class="menu_lien actif"><i class="fas fa-th-large"></i> Tableau de bord</a>
        <a href="liste_appels.php" class="menu_lien"><i class="fas fa-history"></i> Liste des appels</a>
        <a href="#" class="menu_lien"><i class="fas fa-credit-card"></i> Mon abonnement</a>
        <a href="#" class="menu_lien"><i class="fas fa-headset"></i> Support technique</a>
        <a href="#" class="menu_lien"><i class="fas fa-cog"></i> Paramètres</a>
        <div style="margin-top: auto; padding: 0 15px; margin-bottom: 20px;">
            <a href="../actions/deconnexion.php" class="menu_lien" style="background-color: #8b0000; color: white; text-align: center; display: block; border-radius: 8px; padding: 10px;">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>
    </div>

    <div class="zone_principale">
        
        <div class="entete_dashboard">
            <div>
                <h1 style="margin: 0; color: #001f3f;">Bonjour, <?php echo $nom_utilisateur; ?> !</h1>
                <p style="color: #666; margin: 5px 0 0 0;">Bienvenue sur votre portail de communication sécurisé.</p>
            </div>
            <div style="text-align: right;">
                <span class="badge_status" id="badge_etat">Système en ligne</span>
                <p style="font-weight: bold; margin-top: 5px;"><?php echo $date_du_jour; ?></p>
            </div>
        </div>

        <div class="grille_infos">
            <div class="carte_pub">
                <h3>Offre Premium</h3>
                <p>Passez à l'offre illimitée pour seulement 15€/mois. Appels internationaux inclus !</p>
                <button style="background: white; color: #001f3f; border: none; padding: 5px 15px; border-radius: 5px; cursor: pointer;">En savoir plus</button>
            </div>

            <div class="carte_info">
                <h3 style="color: #008080;">Actualités E-Call</h3>
                <p>Amélioration de la qualité audio de 20% sur les lignes internationales.</p>
            </div>

            <div class="carte_info">
                <h3 style="color: #001f3f;">Maintenance</h3>
                <p>Mise à jour système prévue dimanche à 02h00. Le service restera actif.</p>
            </div>
        </div>

        <div class="zone_appel">
            <div id="avatar_appel" class="avatar_appel">
                <i class="fas fa-user"></i>
            </div>
            <h2 id="titre_appel" style="color: #001f3f; margin-bottom: 10px;">Besoin d'assistance immédiate ?</h2>
            
            <div id="affichage_chrono" class="chronometre_affichage">00:00</div>

            <div id="ondes_audio" class="conteneur_ondes">
                <div class="barre_onde"></div>
                <div class="barre_onde"></div>
                <div class="barre_onde"></div>
                <div class="barre_onde"></div>
                <div class="barre_onde"></div>
            </div>

            <div id="commandes_secondaires" class="commandes_appel">
                <button class="btn_commande" title="Couper le micro" onclick="basculerCommande(this)">
                    <i class="fas fa-microphone-slash"></i>
                </button>
                <button class="btn_commande" title="Haut-parleur" onclick="basculerCommande(this)">
                    <i class="fas fa-volume-up"></i>
                </button>
                <button class="btn_commande" title="Enregistrer l'appel" onclick="basculerEnregistrement(this)">
                    <i class="fas fa-circle"></i>
                </button>
            </div>

            <p id="description_appel" style="color: #666; margin-bottom: 30px;">Cliquez sur le bouton ci-dessous pour lancer la simulation d'appel.</p>
            
            <button id="btn_appel" class="bouton_appel_geant" onclick="gererAppel()">
                <i class="fas fa-phone"></i> LANCER UN APPEL
            </button>
            
            <div id="info_attente" style="margin-top: 20px; color: #008080; font-weight: bold;">
                
            </div>
        </div>

    </div>

<script>
    let secondes = 0;
    let minutes = 0;
    let intervalle_chrono = null;
    let en_ligne = false;

    /**
     * GESTION DE L'APPEL (LANCER / RACCROCHER)
     * Mis à jour pour un affichage réaliste des états "En cours" et "Terminé"
     */
    function gererAppel() {
        const bouton = document.getElementById('btn_appel');
        const chrono_div = document.getElementById('affichage_chrono');
        const ondes = document.getElementById('ondes_audio');
        const avatar = document.getElementById('avatar_appel');
        const titre = document.getElementById('titre_appel');
        const desc = document.getElementById('description_appel');
        const info = document.getElementById('info_attente');
        const badge = document.getElementById('badge_etat');
        const commandes = document.getElementById('commandes_secondaires');

        if (!en_ligne) {
            // ÉTAT : LANCEMENT DE L'APPEL
            en_ligne = true;
            
            // Notification au serveur pour créer l'appel et assigner un agent
            notifierStatutServeur('creer_appel');

            // Mise à jour visuelle (Interface "En cours")
            bouton.innerHTML = '<i class="fas fa-phone-slash"></i> RACCROCHER';
            bouton.classList.add('bouton_raccrocher');
            
            chrono_div.style.display = "block";
            ondes.style.display = "flex";
            avatar.style.display = "flex";
            commandes.style.display = "flex";
            
            titre.innerHTML = "Appel en cours...";
            desc.style.display = "none";
            info.style.visibility = "hidden";
            
            // Affichage réaliste "En cours" (Bleu)
            badge.innerHTML = "En cours";
            badge.style.backgroundColor = "#007bff"; 

            // Démarrage du chronomètre local
            intervalle_chrono = setInterval(mettreAJourLeChrono, 1000);

        } else {
            // ÉTAT : RACCROCHAGE
            en_ligne = false;
            clearInterval(intervalle_chrono);

            const duree_a_sauvegarder = chrono_div.innerText;

            // Notification au serveur pour terminer l'appel
            notifierStatutServeur('finaliser_appel', duree_a_sauvegarder);

            // Mise à jour visuelle réaliste "Terminé" (Rouge/Orange selon préférence)
            badge.innerHTML = "Terminé";
            badge.style.backgroundColor = "#ff8c00"; 
            titre.innerHTML = "Appel terminé";

            alert("Appel terminé. Durée totale : " + duree_a_sauvegarder);

            // Temporisation avant réinitialisation pour laisser l'utilisateur voir l'état "Terminé"
            setTimeout(() => {
                reinitialiserInterface(bouton, chrono_div, ondes, avatar, commandes, titre, desc, info, badge);
            }, 2000);
        }
    }

    /**
     * RÉINITIALISATION DE L'INTERFACE
     */
    function reinitialiserInterface(bouton, chrono_div, ondes, avatar, commandes, titre, desc, info, badge) {
        secondes = 0;
        minutes = 0;
        chrono_div.innerText = "00:00";
        chrono_div.style.display = "none";
        ondes.style.display = "none";
        avatar.style.display = "none";
        commandes.style.display = "none";
        
        document.querySelectorAll('.btn_commande').forEach(btn => {
            btn.classList.remove('actif', 'enregistrement_actif');
        });
        
        bouton.innerHTML = '<i class="fas fa-phone"></i> LANCER UN APPEL';
        bouton.classList.remove('bouton_raccrocher');
        
        titre.innerHTML = "Besoin d'assistance immédiate ?";
        desc.style.display = "block";
        info.style.visibility = "visible";
        
        badge.innerHTML = "Système en ligne";
        badge.style.backgroundColor = "#28a745";
    }

    /**
     * CHRONOMÈTRE
     */
    function mettreAJourLeChrono() {
        secondes++;
        if (secondes >= 60) {
            secondes = 0;
            minutes++;
        }
        let affichage_min = minutes < 10 ? "0" + minutes : minutes;
        let affichage_sec = secondes < 10 ? "0" + secondes : secondes;
        document.getElementById('affichage_chrono').innerText = affichage_min + ":" + affichage_sec;
    }

    /**
     * COMMUNICATION SERVEUR (AJAX) - VERSION DIAGNOSTIC COMPLET
     */
    function notifierStatutServeur(action_serveur, la_duree = null) {
        const formulaire_donnees = new FormData();
        formulaire_donnees.append('action', action_serveur);
        
        if (la_duree) {
            formulaire_donnees.append('duree_appel_form', la_duree);
        }

        console.log("Tentative d'envoi vers le serveur :", action_serveur);

        fetch('../actions/enregistrer_appel.php', {
            method: 'POST',
            body: formulaire_donnees
        })
        .then(reponse => {
            if (!reponse.ok) {
                console.error("Le serveur a renvoyé un code erreur :", reponse.status);
                throw new Error('Erreur réseau (Fichier introuvable ou accès refusé)');
            }
            return reponse.text(); 
        })
        .then(texte => {
            try {
                const retour = JSON.parse(texte); 
                
                if (retour.succes) {
                    console.log("Synchro serveur réussie : " + action_serveur);
                    
                    if (typeof rafraichirHistorique === "function") {
                        rafraichirHistorique();
                    }
                } else {
                    console.error("Le PHP a renvoyé une erreur logique :", retour.erreur);
                    if (retour.erreur === "Session absente") {
                        alert("Erreur : Vous semblez être déconnecté.");
                    }
                }
            } catch (e) {
                console.error("Le serveur n'a pas renvoyé du JSON valide. Réponse reçue :");
                console.log(texte); 
            }
        })
        .catch(err => {
            console.error("Échec critique de la communication :", err);
        });
    }

    /**
     * ACTIONS SECONDAIRES
     */
    function basculerCommande(element) { element.classList.toggle('actif'); }
    function basculerEnregistrement(element) { element.classList.toggle('enregistrement_actif'); }
</script>
</body>
</html>