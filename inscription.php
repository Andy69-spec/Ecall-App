<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>E-Call - Inscription Client</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { 
            --navy: #001f3f; 
            --teal: #008080; 
            --argent: #c0c0c0; 
            --blanc: #ffffff; 
        }

        body {
            /* On reprend le dégradé tricolore animé du Login Client */
            background: linear-gradient(-45deg, #001f3f, #008080, #004080, #000a1a);
            background-size: 400% 400%;
            animation: animation_degrade 12s ease infinite;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        @keyframes animation_degrade {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .carte-inscription {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.4);
            width: 100%;
            max-width: 450px;
            text-align: center;
            border-top: 6px solid var(--teal);
            backdrop-filter: blur(10px);
        }

        .logo-ecall {
            font-size: 2.5rem;
            font-weight: 900;
            color: var(--navy);
            letter-spacing: 3px;
            margin-bottom: 5px;
        }

        .sous-titre {
            color: #666;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 30px;
        }

        /* Style des groupes de champs avec icônes */
        .groupe-input {
            position: relative;
            margin-bottom: 15px;
        }

        .groupe-input i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--teal);
        }

        .champ-saisie {
            width: 100%;
            padding: 14px 15px 14px 45px; /* Espace à gauche pour l'icône */
            border: 1px solid #ddd;
            border-radius: 12px;
            font-size: 1rem;
            box-sizing: border-box;
            transition: 0.3s;
            background: #fdfdfd;
        }

        .champ-saisie:focus {
            border-color: var(--teal);
            box-shadow: 0 0 8px rgba(0, 128, 128, 0.2);
            outline: none;
        }

        .btn-inscription {
            width: 100%;
            padding: 16px;
            background: var(--teal);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: 0.4s;
            margin-top: 10px;
        }

        .btn-inscription:hover {
            background: var(--navy);
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .alerte {
            background: #fff0f0;
            color: #d32f2f;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.85rem;
            border-left: 4px solid #d32f2f;
        }

        .lien-retour {
            margin-top: 25px;
            display: block;
            color: #555;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .lien-retour b {
            color: var(--navy);
            transition: 0.3s;
        }

        .lien-retour:hover b {
            color: var(--teal);
        }
    </style>
</head>
<body>

    <div class="carte-inscription">
        <div class="logo-ecall">E-CALL</div>
        <div class="sous-titre">Nouveau Compte Client</div>

        <?php if(isset($_GET['erreur'])): ?>
            <div class="alerte">
                <i class="fas fa-exclamation-circle"></i> 
                <?php 
                    if($_GET['erreur'] == 'mdp_different') echo "Les mots de passe ne sont pas identiques.";
                    if($_GET['erreur'] == 'email_existant') echo "Cette adresse email est déjà utilisée.";
                ?>
            </div>
        <?php endif; ?>

        <form action="actions/inscription_traitement.php" method="POST">
            
            <div class="groupe-input">
                <i class="fas fa-user"></i>
                <input type="text" name="nom_complet_client" class="champ-saisie" placeholder="Nom et Prénom" required>
            </div>

            <div class="groupe-input">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email_client" class="champ-saisie" placeholder="Adresse Email" required>
            </div>

            <div class="groupe-input">
                <i class="fas fa-phone"></i>
                <input type="text" name="telephone_client" class="champ-saisie" placeholder="Téléphone" required>
            </div>

            <div class="groupe-input">
                <i class="fas fa-lock"></i>
                <input type="password" name="mdp_client" class="champ-saisie" placeholder="Mot de passe" required>
            </div>

            <div class="groupe-input">
                <i class="fas fa-check-double"></i>
                <input type="password" name="confirmation_mdp" class="champ-saisie" placeholder="Confirmer mot de passe" required>
            </div>

            <button type="submit" class="btn-inscription">CRÉER MON COMPTE</button>
        </form>

        <a href="login_client.php" class="lien-retour">
            Déjà inscrit ? <b>Se connecter ici</b>
        </a>
    </div>

</body>
</html>