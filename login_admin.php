<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>E-Call - Administration</title>
    <style>
        body {
            background-color: #00050a;
                    background-image: 
                linear-gradient(rgba(0, 128, 128, 0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 128, 128, 0.1) 1px, transparent 1px);
            background-size: 30px 30px;
            font-family: 'Consolas', monospace; /* Police plus "code" pour l'admin */
            height: 100vh; margin: 0; display: flex; align-items: center; justify-content: center;
        }

        .carte-login {
            background: #000;
            padding: 40px; border-radius: 10px;
            border: 1px solid #008080;
            box-shadow: 0 0 20px rgba(0, 128, 128, 0.5);
            width: 380px; text-align: center;
        }

        .logo-ecall { font-size: 2.2rem; font-weight: bold; color: #008080; margin-bottom: 30px; text-shadow: 0 0 10px #008080; }
        .champ-saisie { width: 100%; padding: 12px; margin: 10px 0; background: #111; border: 1px solid #333; color: #00ff00; border-radius: 4px; box-sizing: border-box; }
        .btn-login { width: 100%; padding: 14px; background: #008080; color: black; border: none; font-weight: bold; cursor: pointer; text-transform: uppercase; }
        .btn-login:hover { background: #00ff00; color: black; box-shadow: 0 0 15px #00ff00; }
    </style>
</head>
<body>
    <div class="carte-login">
        <div class="logo-ecall">> E-CALL_ADMIN</div>
        <form action="actions/authentification.php" method="POST">
            <input type="hidden" name="type_utilisateur" value="admin">
            <input type="email" name="email_connexion" class="champ-saisie" placeholder="Root ID" required>
            <input type="password" name="mdp_connexion" class="champ-saisie" placeholder="Terminal Password" required>
            <button type="submit" class="btn-login">EXECUTE_LOGIN</button>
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