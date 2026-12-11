<?php
/**
 * Helpers de sécurité : session, CSRF, échappement, contrôle d'accès.
 */

require_once __DIR__ . '/bootstrap.php';

/**
 * Démarre la session avec des cookies sécurisés (une seule fois).
 */
function start_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
            'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        ]);
        session_start();
    }
}

/**
 * Échappe une valeur pour l'affichage HTML.
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Jeton CSRF de la session (généré si absent).
 */
function csrf_token(): string
{
    start_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Champ caché à placer dans chaque formulaire POST.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Vérifie le jeton CSRF d'une requête POST ; arrête le script s'il est invalide.
 */
function csrf_check(): void
{
    start_session();
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || empty($_SESSION['csrf_token'])
        || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(400);
        exit('Requête invalide (jeton CSRF). Rechargez la page et réessayez.');
    }
}

/**
 * Vrai si un utilisateur (client ou admin) est connecté.
 */
function is_logged_in(): bool
{
    start_session();
    return isset($_SESSION['user_id']);
}

/**
 * Vrai si l'utilisateur connecté est un administrateur.
 */
function is_admin(): bool
{
    start_session();
    return is_logged_in() && ($_SESSION['user_type'] ?? null) === 'administrateur';
}

/**
 * Exige une connexion ; sinon redirige vers la page de connexion.
 */
function require_login(): void
{
    if (!is_logged_in()) {
        redirect(route('connexion', ['retour' => page_courante_get()]));
    }
}

/** Adresse de la page courante si c'est une page affichée (GET), pour y revenir après connexion. */
function page_courante_get(): ?string
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' ? ($_SERVER['REQUEST_URI'] ?? null) : null;
}

/**
 * Exige un compte administrateur ; sinon redirige (non connecté) ou refuse (403).
 */
function require_admin(): void
{
    if (!is_logged_in()) {
        redirect(route('connexion', ['retour' => page_courante_get()]));
    }
    if (!is_admin()) {
        http_response_code(403);
        exit('Accès réservé aux administrateurs.');
    }
}

/**
 * Exige la méthode POST (pour les actions qui modifient des données).
 */
function require_post(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Méthode non autorisée.');
    }
}

/**
 * Journalise une exception et renvoie un texte affichable (déjà échappé) :
 * le détail technique n'est montré qu'en mode debug.
 */
function log_error(Throwable $e): string
{
    error_log('[Regina] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    return e(app_config()['debug'] ? $e->getMessage() : 'erreur technique, veuillez réessayer plus tard');
}
