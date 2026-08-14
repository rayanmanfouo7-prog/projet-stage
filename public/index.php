<?php
/**
 * Point d'entrée unique — toutes les requêtes passent ici.
 * Schéma DB : MCD complet (install.sql)
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Router.php';

$router = new Router();

// ── AUTH ──────────────────────────────────────────────────
$router->add('auth/login',             'AuthController', 'loginForm');
$router->add('auth/login-post',        'AuthController', 'login');
$router->add('auth/register',          'AuthController', 'registerForm');
$router->add('auth/register-post',     'AuthController', 'register');
$router->add('auth/logout',            'AuthController', 'logout');

// ── DASHBOARD ─────────────────────────────────────────────
$router->add('dashboard',              'DashboardController', 'index');

// ── OEUVRES ───────────────────────────────────────────────
$router->add('oeuvre/liste',           'OeuvreController', 'liste');
$router->add('oeuvre/detail',          'OeuvreController', 'detail');
$router->add('oeuvre/ajouter',         'OeuvreController', 'ajouterForm');
$router->add('oeuvre/ajouter-post',    'OeuvreController', 'ajouter');
$router->add('oeuvre/modifier',        'OeuvreController', 'modifierForm');
$router->add('oeuvre/modifier-post',   'OeuvreController', 'modifier');
$router->add('oeuvre/supprimer',       'OeuvreController', 'supprimer');

// ── QR CODES ──────────────────────────────────────────────
$router->add('qrcode',                 'QrcodeController', 'index');
$router->add('qrcode/generer',         'QrcodeController', 'generer');
$router->add('qrcode/regenerer',       'QrcodeController', 'regenerer');

// ── BIBLIOTHÉCAIRES ───────────────────────────────────────
$router->add('bibliote/liste',         'BiblioteController', 'liste');
$router->add('bibliote/ajouter',       'BiblioteController', 'ajouterForm');
$router->add('bibliote/ajouter-post',  'BiblioteController', 'ajouter');
$router->add('bibliote/modifier',      'BiblioteController', 'modifierForm');
$router->add('bibliote/modifier-post', 'BiblioteController', 'modifier');
$router->add('bibliote/supprimer',     'BiblioteController', 'supprimer');

// ── PROFIL VISITEUR ───────────────────────────────────────
$router->add('profil',                 'ProfilController', 'index');
$router->add('profil/modifier',        'ProfilController', 'modifier');

// ── Remapping POST ────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $map = [
        'auth/login'          => 'auth/login-post',
        'auth/register'       => 'auth/register-post',
        'oeuvre/ajouter'      => 'oeuvre/ajouter-post',
        'oeuvre/modifier'     => 'oeuvre/modifier-post',
        'bibliote/ajouter'    => 'bibliote/ajouter-post',
        'bibliote/modifier'   => 'bibliote/modifier-post',
        'profil'              => 'profil/modifier',
    ];
    $current = trim($_GET['route'] ?? '');
    if (isset($map[$current])) $_GET['route'] = $map[$current];
}

$router->dispatch();
