<?php
/**
 * Classe de base pour tous les contrôleurs.
 * Fournit le rendu des vues et la redirection.
 */
abstract class Controller
{
    /**
     * Charge et affiche une vue avec ses données
     *
     * @param string $view   Chemin relatif à app/views/ (ex: 'auth/login')
     * @param array  $data   Variables à extraire dans la vue
     */
    protected function render(string $view, array $data = []): void
    {
        extract($data);
        $viewFile = __DIR__ . '/../app/views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            die("Vue introuvable : $view");
        }

        require_once $viewFile;
    }

    /**
     * Redirige vers une URL relative à BASE_URL
     */
    protected function redirect(string $path = ''): void
    {
        header('Location: ' . BASE_URL . ltrim($path, '/'));
        exit;
    }

    /**
     * Vérifie que l'utilisateur est authentifié, sinon redirige vers login
     */
    protected function requireAuth(): void
    {
        if (empty($_SESSION['user'])) {
            $this->redirect('?route=login');
        }
    }
}
