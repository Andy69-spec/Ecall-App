<?php
session_start();

/**
 * 1. RÉCUPÉRATION DU RÔLE AVANT DESTRUCTION :
 * On identifie qui se déconnecte pour le rediriger vers la bonne page.
 */
$role_utilisateur_actuel = $_SESSION['agent_role'] ?? 'client';

/**
 * 2. NETTOYAGE COMPLET DE LA SESSION :
 * On vide toutes les nouvelles variables (client_id, agent_id, etc.).
 */
$_SESSION = array();

if (ini_get("session.use_cookies")) {
    $parametres_cookies = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $parametres_cookies["path"], $parametres_cookies["domain"],
        $parametres_cookies["secure"], $parametres_cookies["httponly"]
    );
}

session_destroy();

/**
 * 3. REDIRECTION DYNAMIQUE :
 * Basée sur le rôle que l'utilisateur occupait.
 */
if ($role_utilisateur_actuel === 'admin') {
    header("Location: ../login_admin.php");
} elseif ($role_utilisateur_actuel === 'agent') {
    header("Location: ../login_agent.php");
} else {
    header("Location: ../login_client.php");
}
exit();
?>