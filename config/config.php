<?php
/**
 * Configuration globale de l'application
 */

// ── Base de données ──
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'oeuvre');

// ── URL de base (dossier public/) ──
define('BASE_URL', 'http://localhost/oeuvre/public/');

// ── Nom de l'application ──
define('APP_NAME', 'Œuvres Littéraires QR');

// ── Démarrage de session sécurisé ──
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,           // Session jusqu'à fermeture du navigateur
        'path'     => '/',
        'secure'   => false,       // Mettre true en production (HTTPS)
        'httponly' => true,        // Inaccessible via JavaScript
        'samesite' => 'Strict',
    ]);
    session_start();
}
