<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/Visiteur.php';

/**
 * ProfilController — Consultation et modification du profil visiteur.
 */
class ProfilController extends Controller
{
    private Visiteur $model;

    public function __construct()
    {
        $this->model = new Visiteur();
    }

    /** Affiche le profil */
    public function index(): void
    {
        $this->requireAuth();
        $this->render('profil/index', [
            'errors'  => [],
            'success' => '',
        ]);
    }

    /** Met à jour le profil (POST) */
    public function modifier(): void
    {
        $this->requireAuth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('?route=profil');
        }

        $nom      = trim($_POST['nom']    ?? '');
        $prenom   = trim($_POST['prenom'] ?? '');
        $email    = trim($_POST['email']  ?? '');
        $mdp      = trim($_POST['mot_de_passe']  ?? '');
        $confirm  = trim($_POST['confirmation']  ?? '');

        $errors = [];

        if (empty($nom))    $errors[] = 'Le nom est obligatoire.';
        if (empty($prenom)) $errors[] = 'Le prénom est obligatoire.';
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Adresse mail invalide.';
        }
        if (!empty($mdp) && strlen($mdp) < 8) {
            $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }
        if (!empty($mdp) && $mdp !== $confirm) {
            $errors[] = 'Les mots de passe ne correspondent pas.';
        }

        // Email déjà pris par un autre compte
        if (empty($errors)) {
            $existant = $this->model->findByEmail($email);
            if ($existant && $existant['ID_VISITEUR_'] !== $_SESSION['user']['id']) {
                $errors[] = 'Cette adresse mail est déjà utilisée.';
            }
        }

        if (!empty($errors)) {
            $this->render('profil/index', ['errors' => $errors, 'success' => '']);
            return;
        }

        $this->model->mettreAJour(
            $_SESSION['user']['id'],
            $nom, $prenom, $email,
            !empty($mdp) ? $mdp : null
        );

        // Mise à jour de la session
        $_SESSION['user']['nom']    = $nom;
        $_SESSION['user']['prenom'] = $prenom;
        $_SESSION['user']['email']  = $email;

        $this->render('profil/index', ['errors' => [], 'success' => 'Profil mis à jour avec succès.']);
    }
}
