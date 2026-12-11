<?php
/**
 * Messages flash : un message enregistré avant une redirection s'affiche une
 * seule fois sur la page suivante (modèle Post/Redirect/Get).
 */

require_once __DIR__ . '/security.php';

/**
 * Enregistre un message. Types : success, danger, warning, info.
 */
function flash(string $type, string $message): void
{
    start_session();
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

/**
 * Enregistre un message puis redirige (chemin relatif à la racine du projet).
 */
function redirect_with(string $path, string $type, string $message): void
{
    flash($type, $message);
    redirect($path);
}

/**
 * Affiche puis efface les messages en attente (alertes Bootstrap).
 */
function flash_render(): string
{
    start_session();
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);

    $icones = [
        'success' => 'bi-check-circle-fill',
        'danger'  => 'bi-exclamation-octagon-fill',
        'warning' => 'bi-exclamation-triangle-fill',
        'info'    => 'bi-info-circle-fill',
    ];

    $html = '';
    foreach ($messages as $m) {
        $type = isset($icones[$m['type']]) ? $m['type'] : 'info';
        $html .= '<div class="alert alert-' . $type . ' alert-dismissible fade show d-flex align-items-center gap-2" role="'
            . ($type === 'danger' ? 'alert' : 'status') . '">'
            . '<i class="bi ' . $icones[$type] . '" aria-hidden="true"></i>'
            . '<div>' . e($m['message']) . '</div>'
            . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>'
            . '</div>';
    }
    return $html;
}
