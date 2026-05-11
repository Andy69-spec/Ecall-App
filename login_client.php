<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>E-Call - Portail Client</title>
    <style>
        :root { --navy: #001f3f; --teal: #008080; --argent: #c0c0c0; --blanc: #ffffff; }

        body {
            
            background: linear-gradient(-45deg, #001f3f, #008080, #004080, #000a1a);
            background-size: 400% 400%;
            animation: animation_degrade 3s ease infinite;
            font-family: 'Segoe UI', sans-serif;
            height: 100vh; margin: 0; display: flex; align-items: center; justify-content: center;
        }

        @keyframes animation_degrade {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .carte-login {
            background: rgba(161, 223, 188, 0.95);
            padding: 50px; border-radius: 30px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.5);
            width: 400px; text-align: center;
            border-top: 6px solid var(--teal);
            backdrop-filter: blur(10px); /* Effet verre dépoli */
        }

        .logo-ecall { font-size: 3rem; font-weight: 900; color: var(--navy); margin-bottom: 20px; letter-spacing: 3px; }
        .champ-saisie { width: 100%; padding: 15px; margin: 10px 0; border: 1px solid var(--argent); border-radius: 12px; box-sizing: border-box; }
        .btn-login { width: 100%; padding: 16px; background: var(--teal); color: white; border: none; border-radius: 12px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-login:hover { background: var(--navy); transform: translateY(-3px); }
    </style>
</head>
<body>
    <div class="carte-login">
        <div class="logo-ecall">E-CALL</div>
        <p style="color: #666;">ESPACE CLIENT</p>
        <form action="actions/authentification.php" method="POST">
            <input type="hidden" name="type_utilisateur" value="client">
            <input type="email" name="email_connexion" class="champ-saisie" placeholder="Email" required>
            <input type="password" name="mdp_connexion" class="champ-saisie" placeholder="Mot de passe" required>
            <button type="submit" class="btn-login">SE CONNECTER</button>
  <?php if (isset($_GET['erreur'])): ?>
    <div style="background-color: #f8d7da; color: #b22222; border: 1px solid #f5c6cb; padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-family: sans-serif; font-size: 14px;">
        <?php if ($_GET['erreur'] === 'mdp_incorrect'): ?>
            <i class="fas fa-lock"></i> Mot de passe incorrect. Veuillez réessayer.
        <?php elseif ($_GET['erreur'] === 'compte_inexistant'): ?>
            <i class="fas fa-user-times"></i> Ce compte n'existe pas ou l'adresse email est erronée.
        <?php endif; ?>
    </div>
<?php endif; ?>
        </form>
        <a href="inscription.php" style="display:block; margin-top:15px; color:var(--teal); text-decoration:none; font-size:0.9rem;">Créer un compte</a>
    </div>
</body>
</html>