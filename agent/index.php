<?php
session_start();
require_once('../config/connexion.php');

/**
 * RÉPARATION DE LA SÉCURITÉ :
 * On vérifie 'agent_role' au lieu de 'role_session' pour correspondre 
 * aux clés définies lors de la connexion de l'agent.
 */
if (!isset($_SESSION['agent_role']) || ($_SESSION['agent_role'] !== 'agent' && $_SESSION['agent_role'] !== 'admin')) {
    header("Location: ../login_agent.php");
    exit();
}

/**
 * RÉPARATION DES IDENTIFIANTS :
 * On utilise 'agent_id' au lieu de 'id_utilisateur_session'.
 */
$identifiant_agent_connecte = $_SESSION['agent_id'];

// 1. Suppression du compte (Action irréversible)
if (isset($_GET['action']) && $_GET['action'] === 'supprimer_mon_compte') {
    $requete_auto_suppression = $ma_connexion->prepare("DELETE FROM utilisateurs WHERE id_utilisateur = ?");
    $requete_auto_suppression->execute([$identifiant_agent_connecte]);
    
    // On détruit la session après suppression
    session_destroy();
    header("Location: ../login_agent.php?message=compte_supprime");
    exit();
}

// 2. Modification des informations (Anciennement Profil)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bouton_mettre_a_jour_informations'])) {
    $nouveau_nom = $_POST['nom_info_formulaire'];
    $nouvel_email = $_POST['email_info_formulaire'];
    
    $requete_maj_info = $ma_connexion->prepare("UPDATE utilisateurs SET nom_complet = ?, email = ? WHERE id_utilisateur = ?");
    $requete_maj_info->execute([$nouveau_nom, $nouvel_email, $identifiant_agent_connecte]);
    
    // Mise à jour de la session pour l'affichage immédiat
    $_SESSION['agent_nom'] = $nouveau_nom;
    header("Location: index.php?statut=informations_mises_a_jour");
    exit();
}

// --- RÉCUPÉRATION DES INFOS DE L'AGENT ---
$requete_infos = $ma_connexion->prepare("SELECT * FROM utilisateurs WHERE id_utilisateur = ?");
$requete_infos->execute([$identifiant_agent_connecte]);
$donnees_agent = $requete_infos->fetch(PDO::FETCH_ASSOC);

$nom_agent_affichage = htmlspecialchars($donnees_agent['nom_complet'] ?? $_SESSION['agent_nom']);
$email_agent_affichage = htmlspecialchars($donnees_agent['email'] ?? '');
$poste_agent_affichage = htmlspecialchars($donnees_agent['poste'] ?? 'Agent Standard');
$date_du_jour = date('d/m/2026');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>E-Call Agent - Console de Supervision</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { margin: 0; display: flex; background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; color: #333; }

        /* Barre Latérale */
        .sidebar { width: 260px; background-color: #001f3f; color: white; height: 100vh; position: fixed; display: flex; flex-direction: column; }
        .sidebar-header { padding: 25px; text-align: center; background-color: #00152b; border-bottom: 1px solid #008080; }
        .nav-links { flex-grow: 1; padding: 20px 10px; }
        .nav-item { display: flex; align-items: center; padding: 12px 15px; color: #c0c0c0; text-decoration: none; margin-bottom: 8px; border-radius: 8px; transition: 0.3s; cursor: pointer; border: none; background: none; width: 100%; text-align: left; font-size: 15px; }
        .nav-item:hover, .nav-item.active { background-color: #008080; color: white; }
        .nav-item i { margin-right: 15px; width: 20px; }

        /* Contenu Principal */
        .main-content { margin-left: 260px; padding: 25px; width: calc(100% - 260px); }
        .top-bar { background: white; padding: 15px 30px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 25px; }

        /* Widgets et Alertes */
        .alert-appel { background: linear-gradient(90deg, #b22222, #dc3545); color: white; padding: 20px; border-radius: 12px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; animation: pulse 2s infinite; }
        @keyframes pulse { 0% { transform: scale(1); } 50% { transform: scale(1.01); } 100% { transform: scale(1); } }
        
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 25px; }
        .stat-card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); text-align: center; }
        .stat-card p { margin: 10px 0 0 0; font-size: 24px; font-weight: bold; color: #001f3f; }

        .panel { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 25px; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }

        /* --- STYLES DES BOITES DE MESSAGE (SYSTÈME) --- */
        .overlay_systeme { 
            display: none; 
            position: fixed; 
            z-index: 9999; 
            left: 0; top: 0; width: 100%; height: 100%; 
            background: rgba(0, 0, 0, 0.5); 
            align-items: center; justify-content: center; 
        }
        .boite_message_pro { 
            background: #ffffff; 
            width: 450px; 
            border: 1px solid #999; 
            box-shadow: 0 10px 40px rgba(0,0,0,0.4); 
            animation: entreeRapide 0.2s ease-out;
        }
        @keyframes entreeRapide { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
        
        .titre_boite { background: #f0f0f0; padding: 8px 15px; font-size: 13px; font-weight: bold; border-bottom: 1px solid #ccc; display: flex; justify-content: space-between; }
        .corps_boite { padding: 20px; font-size: 14px; }
        .pied_boite { background: #f0f0f0; padding: 10px; text-align: right; border-top: 1px solid #ccc; }

        .champ_système { width: 100%; padding: 8px; margin: 10px 0; border: 1px solid #aaa; box-sizing: border-box; }
        .bouton_boite { padding: 5px 15px; min-width: 70px; cursor: pointer; margin-left: 5px; border: 1px solid #888; }
        .bouton_bleu { background: #001f3f; color: white; border-color: #000; }
        .bouton_rouge { background: #b22222; color: white; border-color: #800; }
        .bouton_zone_critique { background: #fff5f5; color: #b22222; border: 1px solid #ffbaba; width: 100%; text-align: left; padding: 10px; margin-top: 15px; cursor: pointer; border-radius: 4px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <h2 style="margin:0; font-size: 20px; color: #008080;">E-CALL PRO</h2>
            <small style="color: #c0c0c0;">Poste : <?php echo $poste_agent_affichage; ?></small>
        </div>
        <div class="nav-links">
            <a href="index.php" class="nav-item active"><i class="fas fa-chart-line"></i> Tableau de bord</a>
            
            <button class="nav-item" onclick="ouvrirBoite('fenetre_appels')">
                <i class="fas fa-phone-alt"></i> Appels
            </button>

            <button class="nav-item" onclick="ouvrirBoite('fenetre_informations')">
                <i class="fas fa-info-circle"></i> Informations
            </button>
        </div>
        <div style="padding: 20px;">
            <a href="../actions/deconnexion.php" class="nav-item" style="background-color: #8b0000; color: white;">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div style="font-weight: bold; color: #008080;">
                <i class="fas fa-circle" style="font-size: 10px; color: #28a745;"></i> Agent : <?php echo $nom_agent_affichage; ?>
            </div>
            <div style="color: #666;"><i class="far fa-calendar-alt"></i> <?php echo $date_du_jour; ?></div>
        </div>

        <div class="alert-appel">
            <div>
                <i class="fas fa-phone-volume fa-2x" style="margin-right: 15px; vertical-align: middle;"></i>
                <span style="font-size: 18px; font-weight: bold;">STATUT : Synchronisation en direct...</span>
            </div>
            <div>
                <button onclick="ouvrirBoite('fenetre_appels')" style="background: white; color: #dc3545; border: none; padding: 10px 20px; border-radius: 5px; font-weight: bold; cursor: pointer;">VOIR LES APPELS</button>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card"><h3>Appels Traités</h3><p>24</p></div>
            <div class="stat-card"><h3>Temps Moyen</h3><p>04:12</p></div>
            <div class="stat-card"><h3>Satisfaction</h3><p>98%</p></div>
            <div class="stat-card"><h3>Messages</h3><p>12</p></div>
        </div>

        <div class="panel">
            <h2>Historique récent (Aperçu)</h2>
            <div id="apercu_flux_appels">
                <table>
                    <thead><tr><th>Client</th><th>Heure</th><th>Statut</th></tr></thead>
                    <tbody id="corps_tableau_apercu">
                        <tr><td colspan="3" style="text-align:center;">Chargement des données...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- FENÊTRE : APPELS -->
    <div id="fenetre_appels" class="overlay_systeme">
        <div class="boite_message_pro" style="width: 700px;">
            <div class="titre_boite">
                <span><i class="fas fa-phone-alt"></i> Journal des appels en temps réel</span>
                <i class="fas fa-times" onclick="fermerBoite('fenetre_appels')" style="cursor:pointer"></i>
            </div>
            <div class="corps_boite" style="max-height: 400px; overflow-y: auto;">
                <div id="contenu_appels_temps_reel">
                    <!-- Chargé via AJAX -->
                </div>
            </div>
            <div class="pied_boite">
                <button type="button" class="bouton_boite" onclick="fermerBoite('fenetre_appels')">Fermer</button>
            </div>
        </div>
    </div>

    <!-- FENÊTRE : INFORMATIONS -->
    <div id="fenetre_informations" class="overlay_systeme">
        <div class="boite_message_pro">
            <div class="titre_boite">
                <span>Informations de l'agent</span>
                <i class="fas fa-times" onclick="fermerBoite('fenetre_informations')" style="cursor:pointer"></i>
            </div>
            <form action="index.php" method="POST">
                <div class="corps_boite">
                    <p style="margin-top:0; color:#666;">Détails du compte et gestion :</p>
                    <label style="font-size:12px;">Nom complet</label>
                    <input type="text" name="nom_info_formulaire" class="champ_système" value="<?php echo $nom_agent_affichage; ?>" required>
                    
                    <label style="font-size:12px;">Adresse Email</label>
                    <input type="email" name="email_info_formulaire" class="champ_système" value="<?php echo $email_agent_affichage; ?>" required>
                    
                    <label style="font-size:12px;">Poste occupé</label>
                    <input type="text" class="champ_système" value="<?php echo $poste_agent_affichage; ?>" disabled style="background:#eee;">

                    <div style="border-top: 1px solid #eee; margin-top: 15px; padding-top: 10px;">
                        <span style="font-size:11px; color: #b22222; font-weight: bold;">SÉCURITÉ DU COMPTE</span>
                        <button type="button" class="bouton_zone_critique" onclick="ouvrirBoite('fenetre_suppression')">
                            <i class="fas fa-user-slash"></i> Supprimer définitivement mon compte
                        </button>
                    </div>
                </div>
                <div class="pied_boite">
                    <button type="submit" name="bouton_mettre_a_jour_informations" class="bouton_boite bouton_bleu">Enregistrer</button>
                    <button type="button" class="bouton_boite" onclick="fermerBoite('fenetre_informations')">Annuler</button>
                </div>
            </form>
        </div>
    </div>

    <!-- FENÊTRE : CONFIRMATION SUPPRESSION -->
    <div id="fenetre_suppression" class="overlay_systeme">
        <div class="boite_message_pro" style="width: 350px;">
            <div class="titre_boite" style="background: #8b0000; color: white;">
                <span>Avertissement Critique</span>
                <i class="fas fa-times" onclick="fermerBoite('fenetre_suppression')" style="cursor:pointer"></i>
            </div>
            <div class="corps_boite">
                <div style="display: flex; gap: 15px; align-items: center;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 30px; color: #b22222;"></i>
                    <p>Confirmez-vous la suppression de votre compte ? Cette opération est **définitive**.</p>
                </div>
            </div>
            <div class="pied_boite">
                <button type="button" class="bouton_boite bouton_rouge" onclick="window.location.href='index.php?action=supprimer_mon_compte'">Confirmer</button>
                <button type="button" class="bouton_boite" onclick="fermerBoite('fenetre_suppression')">Annuler</button>
            </div>
        </div>
    </div>

<script>
    /**
     * GESTION DES FENÊTRES MODALES
     */
    function ouvrirBoite(id) { 
        const element = document.getElementById(id);
        if (element) element.style.display = 'flex'; 
    }

    function fermerBoite(id) { 
        const element = document.getElementById(id);
        if (element) element.style.display = 'none'; 
    }

    /**
     * SYNCHRONISATION TEMPS RÉEL (FLUX AGENT)
     * On simplifie la mise à jour pour éviter les erreurs de parsing.
     */
    function rafraichirAppels() {
        fetch('flux_appels.php')
            .then(reponse => {
                if (!reponse.ok) throw new Error('Erreur réseau');
                return reponse.text();
            })
            .then(html => {
                // 1. Mise à jour de la zone principale (Flux complet dans la modale)
                const conteneurPrincipal = document.getElementById('contenu_appels_temps_reel');
                if (conteneurPrincipal) {
                    conteneurPrincipal.innerHTML = html;
                }

                // 2. Mise à jour de l'aperçu Dashboard (On injecte tout le tableau ou juste le corps)
                const apercuDashboard = document.getElementById('corps_tableau_apercu');
                if (apercuDashboard) {
                    // Pour plus de sécurité, si flux_appels.php contient déjà une table, 
                    // on tente d'extraire les lignes. Sinon, on met tout le HTML reçu.
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = html;
                    const lignes = tempDiv.querySelector('tbody');
                    
                    if (lignes) {
                        apercuDashboard.innerHTML = lignes.innerHTML;
                    } else {
                        // Si le fichier PHP ne renvoie que des lignes sans table/tbody
                        apercuDashboard.innerHTML = html;
                    }
                }
            })
            .catch(erreur => {
                console.warn('Erreur synchro (Attente du serveur...)');
            });
    }

    /**
     * ACTION : DÉCROCHER UN APPEL
     */
    function decrocherAppel(idAppel) {
        const donnees = new FormData();
        donnees.append('action', 'decrocher_appel');
        donnees.append('id_appel', idAppel);

        fetch('../actions/enregistrer_appel.php', {
            method: 'POST',
            body: donnees
        })
        .then(reponse => reponse.json())
        .then(resultat => {
            if (resultat.succes) {
                rafraichirAppels(); // Rafraîchissement immédiat
            } else {
                alert("Erreur lors de la prise d'appel : " + resultat.erreur);
            }
        })
        .catch(erreur => console.error("Erreur serveur :", erreur));
    }

    // Initialisation
    setInterval(rafraichirAppels, 2000); // 2 secondes suffisent pour la fluidité
    document.addEventListener('DOMContentLoaded', rafraichirAppels);

    window.onclick = function(e) {
        if (e.target.classList.contains('overlay_systeme')) {
            e.target.style.display = 'none';
        }
    }
</script>
</body>
</html>