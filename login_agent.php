<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>E-Call - Session Agent</title>
    <style>
        :root { --navy: #001f3f; --teal: #008080; }

        body {
            background: linear-gradient(rgba(0, 31, 63, 0.7), rgba(0, 10, 26, 0.8)), 
                url('call_center.jpg');
            background-size: cover;
            background-position: center;
            font-family: 'Segoe UI', sans-serif;
            height: 100vh; margin: 0; display: flex; align-items: center; justify-content: center;
        }

        .carte-login {
            background: rgba(255, 255, 255, 0.9);
            padding: 50px; border-radius: 20px;
            width: 400px; text-align: center;
            border-left: 8px solid var(--navy);
            backdrop-filter: blur(15px);
        }

        .logo-ecall { font-size: 2.5rem; font-weight: 800; color: var(--navy); margin-bottom: 10px; }
        .champ-saisie { width: 100%; padding: 15px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .btn-login { width: 100%; padding: 16px; background: var(--navy); color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
        .btn-login:hover { background: var(--teal); }
    </style>
</head>
<body>
    <div class="carte-login">
        <div class="logo-ecall">E-CALL</div>
        <p style="letter-spacing: 2px; color: #444;">PORTAIL COLLABORATEUR</p>
        <form action="actions/authentification.php" method="POST">
            <input type="hidden" name="type_utilisateur" value="agent">
            <input type="email" name="email_connexion" class="champ-saisie" placeholder="Identifiant Agent" required>
            <input type="password" name="mdp_connexion" class="champ-saisie" placeholder="Mot de passe" required>
            <button type="submit" class="btn-login">OUVRIR LA SESSION</button>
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
    </div>
</body>
</html>