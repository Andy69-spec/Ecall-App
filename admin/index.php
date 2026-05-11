<?php
session_start();
require_once('../config/connexion.php');

// --- PROTECTION DE LA SESSION ADMIN ---
// On vérifie si l'admin est bien connecté avec une clé spécifique 'admin_role'
if (!isset($_SESSION['admin_role']) || $_SESSION['admin_role'] !== 'admin') {
    header("Location: ../login_admin.php?erreur=acces_interdit"); 
    exit();
}

$nom_administrateur_connecte = htmlspecialchars($_SESSION['admin_nom']);

// --- LOGIQUE CRUD : TRAITEMENT DES ACTIONS ---

// 1. Action de Suppression
if (isset($_GET['action']) && $_GET['action'] === 'supprimer' && isset($_GET['id'])) {
    $identifiant_utilisateur_a_supprimer = $_GET['id'];
    // Empêcher l'admin de se supprimer lui-même (clé admin_id)
    if ($identifiant_utilisateur_a_supprimer != $_SESSION['admin_id']) {
        $requete_suppression_utilisateur = $ma_connexion->prepare("DELETE FROM utilisateurs WHERE id_utilisateur = ?");
        $requete_suppression_utilisateur->execute([$identifiant_utilisateur_a_supprimer]);
        header("Location: index.php?statut=supprime");
        exit();
    }
}

// 2. Action d'Ajout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bouton_ajouter_utilisateur'])) {
    $nom_complet_saisi = $_POST['nom_complet_formulaire'];
    $email_utilisateur_saisi = $_POST['email_formulaire'];
    $mot_de_passe_saisi = password_hash($_POST['mot_de_passe_formulaire'], PASSWORD_DEFAULT);
    $role_choisi_saisi = $_POST['role_utilisateur_formulaire'];
    $poste_final_saisi = ($role_choisi_saisi === 'agent') ? $_POST['poste_liste_deroulante_formulaire'] : NULL;

    $requete_insertion = $ma_connexion->prepare("INSERT INTO utilisateurs (nom_complet, email, mot_de_passe, role_utilisateur, poste) VALUES (?, ?, ?, ?, ?)");
    $requete_insertion->execute([$nom_complet_saisi, $email_utilisateur_saisi, $mot_de_passe_saisi, $role_choisi_saisi, $poste_final_saisi]);
    header("Location: index.php?statut=ajoute");
    exit();
}

// 3. Action de Modification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bouton_modifier_final'])) {
    $id_a_modifier = $_POST['id_utilisateur_modif'];
    $nom_modif = $_POST['nom_modif'];
    $email_modif = $_POST['email_modif'];
    $role_modif = $_POST['role_modif'];
    $poste_modif = ($role_modif === 'agent') ? $_POST['poste_modif_liste'] : NULL;

    $requete_mise_a_jour = $ma_connexion->prepare("UPDATE utilisateurs SET nom_complet = ?, email = ?, role_utilisateur = ?, poste = ? WHERE id_utilisateur = ?");
    $requete_mise_a_jour->execute([$nom_modif, $email_modif, $role_modif, $poste_modif, $id_a_modifier]);
    header("Location: index.php?statut=modifie");
    exit();
}

// --- RÉCUPÉRATION DES LISTES ---
$requete_agents = $ma_connexion->query("SELECT * FROM utilisateurs WHERE role_utilisateur = 'agent' ORDER BY id_utilisateur DESC");
$liste_complete_des_agents = $requete_agents->fetchAll(PDO::FETCH_ASSOC);

$requete_admins = $ma_connexion->query("SELECT * FROM utilisateurs WHERE role_utilisateur = 'admin' ORDER BY id_utilisateur DESC");
$liste_complete_des_admins = $requete_admins->fetchAll(PDO::FETCH_ASSOC);

$requete_clients = $ma_connexion->query("SELECT * FROM utilisateurs WHERE role_utilisateur = 'client' ORDER BY id_utilisateur DESC");
$liste_complete_des_clients = $requete_clients->fetchAll(PDO::FETCH_ASSOC);

// --- STATISTIQUES ---
$requete_stats = $ma_connexion->query("
    SELECT 
        SUM(CASE WHEN LOWER(statut_appel) LIKE 'en%cours' THEN 1 ELSE 0 END) as nb_en_cours,
        SUM(CASE WHEN LOWER(statut_appel) LIKE 'termin%' THEN 1 ELSE 0 END) as nb_termines
    FROM appels
");
$stats_initiales = $requete_stats->fetch(PDO::FETCH_ASSOC);
$total_appels_en_cours = $stats_initiales['nb_en_cours'] ?? 0;
$total_appels_termines = $stats_initiales['nb_termines'] ?? 0;

$requete_tous_les_appels = $ma_connexion->query("
    SELECT a.*, 
           u_client.nom_complet AS nom_client, 
           u_agent.nom_complet AS nom_agent 
    FROM appels a
    LEFT JOIN utilisateurs u_client ON a.id_client = u_client.id_utilisateur
    LEFT JOIN utilisateurs u_agent ON a.id_agent = u_agent.id_utilisateur
    ORDER BY a.date_appel DESC
");
$liste_appels_monitoring = $requete_tous_les_appels->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>E-Call Admin - Gestion des Utilisateurs</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { margin: 0; display: flex; background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .barre_laterale_admin { width: 280px; background-color: #001f3f; color: white; height: 100vh; position: fixed; box-shadow: 4px 0 10px rgba(0,0,0,0.1); z-index: 100; }
        .logo_section_admin { padding: 30px; text-align: center; background-color: #00152b; border-bottom: 3px solid #008080; }
        .liens_navigation_admin { padding: 20px; }
        .lien_navigation_item { display: flex; align-items: center; padding: 15px; color: #c0c0c0; text-decoration: none; border-radius: 10px; margin-bottom: 10px; transition: 0.3s; cursor: pointer; }
        .lien_navigation_item:hover, .lien_navigation_item.onglet_actif { background-color: #008080; color: white; }
        .lien_navigation_item i { margin-right: 15px; width: 20px; text-align: center; }
        
        .zone_contenu_principal { margin-left: 280px; padding: 40px; width: calc(100% - 280px); }
        .en_tete_page { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        
        .panneau_de_gestion { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 5px 25px rgba(0,0,0,0.05); margin-bottom: 30px; display: none; }
        .panneau_de_gestion.affichage_visible { display: block; }
        
        .tableau_donnees_utilisateurs { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .tableau_donnees_utilisateurs th { text-align: left; padding: 15px; background-color: #f8f9fa; color: #001f3f; border-bottom: 2px solid #dee2e6; }
        .tableau_donnees_utilisateurs td { padding: 15px; border-bottom: 1px solid #eee; }
        
        .grille_stats_appels { display: flex; gap: 20px; margin-bottom: 25px; }
        .carte_stat { 
            flex: 1; background: #fff; padding: 20px; border-radius: 10px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-bottom: 4px solid #ddd;
        }
        .stat_rouge { border-color: #b22222; }
        .stat_verte { border-color: #28a745; }
        .icone_stat { font-size: 2rem; opacity: 0.3; }
        .badge_appel { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .badge_en_cours { background: #ffebeb; color: #b22222; animation: clignoter 1.5s infinite; }
        .badge_termine { background: #e8f5e9; color: #2e7d32; }
        
        @keyframes clignoter { 50% { opacity: 0.5; } }

        .conteneur_actions_crud { display: flex; gap: 5px; justify-content: center; }
        .bouton_action_crud { padding: 8px 10px; border-radius: 5px; color: white; text-decoration: none; font-size: 11px; display: flex; align-items: center; gap: 5px; border: none; cursor: pointer; transition: 0.2s; font-weight: bold; }
        .bouton_voir { background-color: #004080; }
        .bouton_modifier { background-color: #008080; }
        .bouton_supprimer { background-color: #b22222; }
        .bouton_principal_ajouter { background-color: #008080; color: white; border: none; padding: 12px 20px; border-radius: 8px; cursor: pointer; font-weight: bold; }
        
        .fond_modale_utilisateur { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); }
        .contenu_fenetre_modale { background: white; margin: 5% auto; width: 450px; padding: 30px; border-radius: 15px; box-shadow: 0 5px 30px rgba(0,0,0,0.3); }
        .champ_formulaire_saisie { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 8px; box-sizing: border-box; }
        .etiquette_formulaire { display: block; margin-bottom: 5px; color: #666; font-weight: bold; font-size: 13px; }
    </style>
</head>
<body>

    <div class="barre_laterale_admin">
        <div class="logo_section_admin"><h2>E-CALL <span style="color: #008080;">ADMIN</span></h2></div>
        <div class="liens_navigation_admin">
            <div onclick="changerOngletAdmin('dashboard_statistiques')" class="lien_navigation_item onglet_actif" id="menu_statistiques"><i class="fas fa-chart-pie"></i> Vue d'ensemble</div>
            <div onclick="changerOngletAdmin('gestion_appels')" class="lien_navigation_item" id="menu_appels"><i class="fas fa-phone-alt"></i> Monitoring Appels</div>
            <div onclick="changerOngletAdmin('gestion_agents')" class="lien_navigation_item" id="menu_agents"><i class="fas fa-headset"></i> Liste des Agents</div>
            <div onclick="changerOngletAdmin('gestion_admins')" class="lien_navigation_item" id="menu_admins"><i class="fas fa-user-shield"></i> Liste des Admins</div>
            <div onclick="changerOngletAdmin('gestion_clients')" class="lien_navigation_item" id="menu_clients"><i class="fas fa-users"></i> Liste des Clients</div>
            <a href="../actions/deconnexion_admin.php" class="lien_navigation_item" style="margin-top: 50px; background-color: #b22222; color: white;"><i class="fas fa-power-off"></i> DÉCONNEXION</a>
        </div>
    </div>

    <div class="zone_contenu_principal">
        <div class="en_tete_page">
            <div>
                <h1>Panneau de Gestion</h1>
                <p>Administrateur : <strong><?php echo $nom_administrateur_connecte; ?></strong></p>
            </div>
            <button class="bouton_principal_ajouter" onclick="ouvrirFenetreSaisie()">
                <i class="fas fa-user-plus"></i> CRÉER PERSONNEL
            </button>
        </div>

        <div id="dashboard_statistiques" class="panneau_de_gestion affichage_visible">
            <h2>Tableau de Bord Administratif</h2>
            <div style="display: flex; gap: 20px; margin-top: 20px;">
                <div style="flex: 1; background: white; padding: 20px; border-radius: 10px; border-left: 5px solid #008080; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    <h3 style="margin: 0; font-size: 14px; color: #666;">TOTAL AGENTS</h3>
                    <p style="font-size: 24px; font-weight: bold; margin: 10px 0 0 0;"><?php echo count($liste_complete_des_agents); ?></p>
                </div>
                <div style="flex: 1; background: white; padding: 20px; border-radius: 10px; border-left: 5px solid #001f3f; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    <h3 style="margin: 0; font-size: 14px; color: #666;">TOTAL ADMINS</h3>
                    <p style="font-size: 24px; font-weight: bold; margin: 10px 0 0 0;"><?php echo count($liste_complete_des_admins); ?></p>
                </div>
                <div style="flex: 1; background: white; padding: 20px; border-radius: 10px; border-left: 5px solid #b22222; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    <h3 style="margin: 0; font-size: 14px; color: #666;">TOTAL CLIENTS</h3>
                    <p style="font-size: 24px; font-weight: bold; margin: 10px 0 0 0;"><?php echo count($liste_complete_des_clients); ?></p>
                </div>
            </div>
        </div>

        <div id="gestion_appels" class="panneau_de_gestion">
            <h2><i class="fas fa-phone-alt" style="color: #008080;"></i> Surveillance des Appels</h2>
            <div class="grille_stats_appels">
                <div class="carte_stat stat_rouge">
                    <div>
                        <h3 id="total_en_cours" style="margin:0; font-size: 2rem;"><?php echo $total_appels_en_cours; ?></h3>
                        <p style="margin:0; color:#666;">Appels en cours</p>
                    </div>
                    <i class="fas fa-phone-volume icone_stat" style="color: #b22222;"></i>
                </div>
                <div class="carte_stat stat_verte">
                    <div>
                        <h3 id="total_termines" style="margin:0; font-size: 2rem;"><?php echo $total_appels_termines; ?></h3>
                        <p style="margin:0; color:#666;">Appels terminés</p>
                    </div>
                    <i class="fas fa-history icone_stat" style="color: #28a745;"></i>
                </div>
            </div>
            <table class="tableau_donnees_utilisateurs">
                <thead>
                    <tr>
                        <th>Date / Heure</th>
                        <th>Client</th>
                        <th>Agent</th>
                        <th>Statut</th>
                        <th style="text-align:center;">Action</th>
                    </tr>
                </thead>
                <tbody id="corps_tableau_appels">
                    <?php foreach ($liste_appels_monitoring as $appel): 
                        $statut_reel = strtolower($appel['statut_appel']);
                    ?>
                        <tr>
                            <td><?php echo date('d/m/Y H:i', strtotime($appel['date_appel'])); ?></td>
                            <td><strong><?php echo htmlspecialchars($appel['nom_client'] ?? 'Inconnu'); ?></strong></td>
                            <td><?php echo htmlspecialchars($appel['nom_agent'] ?? 'En attente...'); ?></td>
                            <td>
                                <span class="badge_appel <?php echo (strpos($statut_reel, 'en') !== false) ? 'badge_en_cours' : 'badge_termine'; ?>">
                                    <?php echo htmlspecialchars($appel['statut_appel']); ?>
                                </span>
                            </td>
                            <td style="text-align:center;">
                                <button class="bouton_action_crud bouton_voir" title="Détails" onclick='voirDetailsAppel(<?php echo json_encode($appel); ?>)'>
                                    <i class="fas fa-search-plus"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div id="gestion_agents" class="panneau_de_gestion">
            <h2><i class="fas fa-headset" style="color: #008080;"></i> Gestion des Agents</h2>
            <table class="tableau_donnees_utilisateurs">
                <thead><tr><th>Nom Complet</th><th>Email</th><th>Poste</th><th style="text-align: center;">Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($liste_complete_des_agents as $agent) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($agent['nom_complet']); ?></td>
                        <td><?php echo htmlspecialchars($agent['email']); ?></td>
                        <td><strong style="color: #008080;"><?php echo htmlspecialchars($agent['poste'] ?? 'Standard'); ?></strong></td>
                        <td>
                            <div class="conteneur_actions_crud">
                                <button class="bouton_action_crud bouton_voir" onclick='voirDetails(<?php echo json_encode($agent); ?>)'><i class="fas fa-eye"></i></button>
                                <button class="bouton_action_crud bouton_modifier" onclick='ouvrirModaleModif(<?php echo json_encode($agent); ?>)'><i class="fas fa-edit"></i></button>
                                <a href="index.php?action=supprimer&id=<?php echo $agent['id_utilisateur']; ?>" class="bouton_action_crud bouton_supprimer" onclick="return confirm('Supprimer cet agent ?')"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div id="gestion_admins" class="panneau_de_gestion">
            <h2><i class="fas fa-user-shield" style="color: #001f3f;"></i> Liste des Administrateurs</h2>
            <table class="tableau_donnees_utilisateurs">
                <thead><tr><th>Nom Complet</th><th>Email</th><th style="text-align: center;">Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($liste_complete_des_admins as $admin) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($admin['nom_complet']); ?></td>
                        <td><?php echo htmlspecialchars($admin['email']); ?></td>
                        <td>
                            <div class="conteneur_actions_crud">
                                <button class="bouton_action_crud bouton_voir" onclick='voirDetails(<?php echo json_encode($admin); ?>)'><i class="fas fa-eye"></i></button>
                                <button class="bouton_action_crud bouton_modifier" onclick='ouvrirModaleModif(<?php echo json_encode($admin); ?>)'><i class="fas fa-edit"></i></button>
                                <?php if ($admin['id_utilisateur'] != $_SESSION['admin_id']): ?>
                                <a href="index.php?action=supprimer&id=<?php echo $admin['id_utilisateur']; ?>" class="bouton_action_crud bouton_supprimer" onclick="return confirm('Supprimer cet administrateur ?')"><i class="fas fa-trash"></i></a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div id="gestion_clients" class="panneau_de_gestion">
            <h2><i class="fas fa-users" style="color: #b22222;"></i> Liste des Clients</h2>
            <table class="tableau_donnees_utilisateurs">
                <thead><tr><th>Nom Complet</th><th>Email</th><th style="text-align: center;">Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($liste_complete_des_clients as $client) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($client['nom_complet']); ?></td>
                        <td><?php echo htmlspecialchars($client['email']); ?></td>
                        <td>
                            <div class="conteneur_actions_crud">
                                <button class="bouton_action_crud bouton_voir" onclick='voirDetails(<?php echo json_encode($client); ?>)'><i class="fas fa-eye"></i></button>
                                <button class="bouton_action_crud bouton_modifier" onclick='ouvrirModaleModif(<?php echo json_encode($client); ?>)'><i class="fas fa-edit"></i></button>
                                <a href="index.php?action=supprimer&id=<?php echo $client['id_utilisateur']; ?>" class="bouton_action_crud bouton_supprimer" onclick="return confirm('Supprimer ce client ?')"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODALES -->
    <div id="fenetre_saisie_utilisateur" class="fond_modale_utilisateur">
        <div class="contenu_fenetre_modale">
            <h2>Nouvel Utilisateur</h2>
            <form action="index.php" method="POST">
                <label class="etiquette_formulaire">Nom complet</label>
                <input type="text" name="nom_complet_formulaire" class="champ_formulaire_saisie" required>
                <label class="etiquette_formulaire">Email</label>
                <input type="email" name="email_formulaire" class="champ_formulaire_saisie" required>
                <label class="etiquette_formulaire">Mot de passe</label>
                <input type="password" name="mot_de_passe_formulaire" class="champ_formulaire_saisie" required>
                <label class="etiquette_formulaire">Rôle</label>
                <select name="role_utilisateur_formulaire" class="champ_formulaire_saisie" id="role_ajout" onchange="basculerPoste('role_ajout', 'bloc_poste_ajout')">
                    <option value="agent">Agent</option>
                    <option value="admin">Admin</option>
                    <option value="client">Client</option>
                </select>
                <div id="bloc_poste_ajout">
                    <label class="etiquette_formulaire">Poste</label>
                    <select name="poste_liste_deroulante_formulaire" class="champ_formulaire_saisie">
                        <option value="Support Technique">Support Technique</option>
                        <option value="Service Client">Service Client</option>
                        <option value="Ventes">Ventes</option>
                        <option value="Réceptionniste">Réceptionniste</option>
                    </select>
                </div>
                <button type="submit" name="bouton_ajouter_utilisateur" class="bouton_principal_ajouter" style="width:100%">VALIDER</button>
                <button type="button" onclick="fermerFenetreSaisie()" class="bouton_action_crud bouton_supprimer" style="width:100%; margin-top:10px; justify-content:center">ANNULER</button>
            </form>
        </div>
    </div>

    <div id="modale_modification" class="fond_modale_utilisateur">
        <div class="contenu_fenetre_modale">
            <h2>Modifier l'utilisateur</h2>
            <form action="index.php" method="POST">
                <input type="hidden" name="id_utilisateur_modif" id="id_modif">
                <label class="etiquette_formulaire">Nom</label>
                <input type="text" name="nom_modif" id="nom_modif_input" class="champ_formulaire_saisie">
                <label class="etiquette_formulaire">Email</label>
                <input type="email" name="email_modif" id="email_modif_input" class="champ_formulaire_saisie">
                <label class="etiquette_formulaire">Rôle</label>
                <select name="role_modif" id="role_modif_input" class="champ_formulaire_saisie" onchange="basculerPoste('role_modif_input', 'bloc_poste_modif')">
                    <option value="agent">Agent</option>
                    <option value="admin">Admin</option>
                    <option value="client">Client</option>
                </select>
                <div id="bloc_poste_modif">
                    <label class="etiquette_formulaire">Poste</label>
                    <select name="poste_modif_liste" id="poste_modif_champ" class="champ_formulaire_saisie">
                        <option value="Support Technique">Support Technique</option>
                        <option value="Service Client">Service Client</option>
                        <option value="Ventes">Ventes</option>
                        <option value="Réceptionniste">Réceptionniste</option>
                    </select>
                </div>
                <button type="submit" name="bouton_modifier_final" class="bouton_principal_ajouter" style="width:100%">ENREGISTRER</button>
                <button type="button" onclick="document.getElementById('modale_modification').style.display='none'" class="bouton_action_crud bouton_supprimer" style="width:100%; margin-top:10px; justify-content:center">ANNULER</button>
            </form>
        </div>
    </div>

<script>
    /**
     * GESTION DE LA NAVIGATION PAR ONGLETS
     */
    function changerOngletAdmin(id) {
        document.querySelectorAll('.panneau_de_gestion').forEach(p => p.classList.remove('affichage_visible'));
        const panneauCible = document.getElementById(id);
        if (panneauCible) panneauCible.classList.add('affichage_visible');

        document.querySelectorAll('.lien_navigation_item').forEach(l => l.classList.remove('onglet_actif'));
        const partiesId = id.split('_');
        const menuId = 'menu_' + partiesId[partiesId.length - 1];
        const elementMenu = document.getElementById(menuId);
        if (elementMenu) elementMenu.classList.add('onglet_actif');
    }

    /**
     * SYNCHRONISATION TEMPS RÉEL (AJAX)
     * Correction du chemin vers le dossier 'actions'
     */
   function rafraichirAppels() {
    fetch('../actions/flux_admin_appels.php') 
        .then(reponse => {
            if (!reponse.ok) throw new Error('Erreur de connexion au flux');
            return reponse.text();
        })
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            // CORRECTION ICI : On cible 'corps_tableau_appels' qui est l'ID réel dans votre HTML
            const corpsRecu = doc.querySelector('#corps_tableau_flux_admin');
            const tableauAdmin = document.getElementById('corps_tableau_appels'); // Changé ici
            
            if (corpsRecu && tableauAdmin) {
                tableauAdmin.innerHTML = corpsRecu.innerHTML;
            }

            // Mise à jour des compteurs (total_en_cours et total_termines)
            const blocData = doc.querySelector('#donnees_compteurs_admin');
            if (blocData) {
                const txtEnCours = document.getElementById('total_en_cours');
                const txtTermines = document.getElementById('total_termines');
                if(txtEnCours) txtEnCours.innerText = blocData.getAttribute('data-en-cours');
                if(txtTermines) txtTermines.innerText = blocData.getAttribute('data-termines');
            }
        })
        .catch(erreur => console.error('Erreur de synchronisation :', erreur));
}
    // Intervalle de mise à jour (2 secondes)
    setInterval(rafraichirAppels, 2000); 

    /**
     * GESTION DES FENÊTRES MODALES (UTILISATEURS)
     */
    function ouvrirFenetreSaisie() { document.getElementById('fenetre_saisie_utilisateur').style.display = 'block'; }
    function fermerFenetreSaisie() { document.getElementById('fenetre_saisie_utilisateur').style.display = 'none'; }

    function basculerPoste(selectId, blocId) {
        const selectElem = document.getElementById(selectId);
        const blocElem = document.getElementById(blocId);
        if (selectElem && blocElem) {
            // Un agent ou un admin peuvent avoir un poste spécifique
            blocElem.style.display = (selectElem.value === 'agent' || selectElem.value === 'admin') ? 'block' : 'none';
        }
    }

    function voirDetailsAppel(appel) {
        alert("Détails de l'appel\n----------------------\n" +
              "Client : " + (appel.nom_client || "Inconnu") + "\n" +
              "Agent : " + (appel.nom_agent || "Non assigné") + "\n" +
              "Statut : " + appel.statut_appel + "\n" +
              "Date : " + appel.date_appel);
    }

    function ouvrirModaleModif(donnees) {
        document.getElementById('id_modif').value = donnees.id_utilisateur;
        document.getElementById('nom_modif_input').value = donnees.nom_complet;
        document.getElementById('email_modif_input').value = donnees.email;
        document.getElementById('role_modif_input').value = donnees.role_utilisateur;
        
        const champPoste = document.getElementById('poste_modif_champ');
        if(champPoste && donnees.poste) {
            champPoste.value = donnees.poste;
        }
        
        basculerPoste('role_modif_input', 'bloc_poste_modif');
        document.getElementById('modale_modification').style.display = 'block';
    }

    
    window.onclick = function(e) { 
        if (e.target.classList.contains('fond_modale_utilisateur')) e.target.style.display = 'none'; 
    }
    
    
    document.addEventListener('DOMContentLoaded', () => {
        rafraichirAppels();
        basculerPoste('role_ajout', 'bloc_poste_ajout');
    });
</script>
</body>
</html>