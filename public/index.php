<?php
/**
 * Point d'entrée unique de l'application
 * Toutes les requêtes passent par ici via .htaccess
 */

// ── Chargement de la configuration ──
require_once __DIR__ . '/../config/config.php';

// ── Chargement du cœur ──
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Router.php';

// ── Définition des routes ──
$router = new Router();

// Auth
$router->add('auth/login',    'AuthController', 'loginForm');
$router->add('auth/login-post', 'AuthController', 'login');     // POST login
$router->add('auth/register', 'AuthController', 'registerForm');
$router->add('auth/register-post', 'AuthController', 'register'); // POST register
$router->add('auth/logout',   'AuthController', 'logout');

// Dashboard
$router->add('dashboard',     'DashboardController', 'index');

// ── Dispatch selon méthode HTTP ──
// Les formulaires POST ont leur propre route
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $route = trim($_GET['route'] ?? '');
    // Remappe les routes POST
    if ($route === 'auth/login')    $_GET['route'] = 'auth/login-post';
    if ($route === 'auth/register') $_GET['route'] = 'auth/register-post';
}

// ── Lancement du routeur ──
$router->dispatch();
