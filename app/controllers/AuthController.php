<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/Visiteur.php';

/**
 * AuthController — Gère l'inscription, la connexion et la déconnexion.
 */
class AuthController extends Controller
{
    private Visiteur $visiteurModel;

    public function __construct()
    {
        $this->visiteurModel = new Visiteur();
    }

    // ──────────────────────────────────────────
    //  FORMULAIRE DE CONNEXION (GET)
    // ──────────────────────────────────────────
    public function loginForm(): void
    {
        // Déjà connecté → dashboard
        if (!empty($_SESSION['user'])) {
            $this->redirect('?route=dashboard');
        }
        $this->render('auth/login', ['error' => '']);
    }

    // ──────────────────────────────────────────
    //  TRAITEMENT CONNEXION (POST)
    // ──────────────────────────────────────────
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('?route=auth/login');
        }

        $email    = trim($_POST['email']       ?? '');
        $password = trim($_POST['mot_de_passe'] ?? '');
        $error    = '';

        // Validation basique
        if (empty($email) || empty($password)) {
            $error = 'Veuillez remplir tous les champs.';
            $this->render('auth/login', ['error' => $error]);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Adresse mail invalide.';
            $this->render('auth/login', ['error' => $error]);
            return;
        }

        // Authentification
        $visiteur = $this->visiteurModel->authentifier($email, $password);

        if (!$visiteur) {
            $error = 'Email ou mot de passe incorrect.';
            $this->render('auth/login', ['error' => $error]);
            return;
        }

        // Régénérer l'ID de session (protection fixation de session)
        session_regenerate_id(true);

        // Stocker en session (sans le mot de passe)
        $_SESSION['user'] = [
            'id'     => $visiteur['ID_VISITEUR_'],
            'nom'    => $visiteur['NOM'],
            'prenom' => $visiteur['PRENOM'],
            'email'  => $visiteur['ADDRESSE_MAIL'],
        ];

        $this->redirect('?route=dashboard');
    }

    // ──────────────────────────────────────────
    //  FORMULAIRE D'INSCRIPTION (GET)
    // ──────────────────────────────────────────
    public function registerForm(): void
    {
        if (!empty($_SESSION['user'])) {
            $this->redirect('?route=dashboard');
        }
        $this->render('auth/register', ['errors' => [], 'old' => []]);
    }

    // ──────────────────────────────────────────
    //  TRAITEMENT INSCRIPTION (POST)
    // ──────────────────────────────────────────
    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('?route=auth/register');
        }

        $nom      = trim($_POST['nom']           ?? '');
        $prenom   = trim($_POST['prenom']         ?? '');
        $email    = trim($_POST['email']          ?? '');
        $password = trim($_POST['mot_de_passe']   ?? '');
        $confirm  = trim($_POST['confirmation']   ?? '');

        $errors = [];
        $old    = compact('nom', 'prenom', 'email');

        // Validations
        if (empty($nom))    $errors[] = 'Le nom est obligatoire.';
        if (empty($prenom)) $errors[] = 'Le prénom est obligatoire.';
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Adresse mail invalide.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Les mots de passe ne correspondent pas.';
        }
        if (empty($errors) && $this->visiteurModel->emailExiste($email)) {
            $errors[] = 'Cette adresse mail est déjà utilisée.';
        }

        if (!empty($errors)) {
            $this->render('auth/register', ['errors' => $errors, 'old' => $old]);
            return;
        }

        // Création du compte
        $ok = $this->visiteurModel->creer($nom, $prenom, $email, $password);

        if (!$ok) {
            $errors[] = 'Une erreur est survenue. Veuillez réessayer.';
            $this->render('auth/register', ['errors' => $errors, 'old' => $old]);
            return;
        }

        // Connexion automatique après inscription
        $visiteur = $this->visiteurModel->findByEmail($email);
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'     => $visiteur['ID_VISITEUR_'],
            'nom'    => $visiteur['NOM'],
            'prenom' => $visiteur['PRENOM'],
            'email'  => $visiteur['ADDRESSE_MAIL'],
        ];

        $this->redirect('?route=dashboard');
    }

    // ──────────────────────────────────────────
    //  DÉCONNEXION
    // ──────────────────────────────────────────
    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        $this->redirect('?route=auth/login');
    }
}
