<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/Bibliotecaire.php';

/**
 * BiblioteController — CRUD des bibliothécaires (réservé aux admins).
 * Pour l'instant accessible à tout utilisateur connecté (rôle admin à implémenter).
 */
class BiblioteController extends Controller
{
    private Bibliotecaire $model;

    public function __construct()
    {
        $this->model = new Bibliotecaire();
    }

    /** Liste */
    public function liste(): void
    {
        $this->requireAuth();
        $this->render('bibliote/liste', [
            'bibliotecaires' => $this->model->getAll(),
        ]);
    }

    /** Formulaire ajout */
    public function ajouterForm(): void
    {
        $this->requireAuth();
        $this->render('bibliote/form', [
            'bib'    => null,
            'errors' => [],
            'mode'   => 'ajouter',
        ]);
    }

    /** Traitement ajout */
    public function ajouter(): void
    {
        $this->requireAuth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('?route=bibliote/ajouter');
        }

        [$data, $errors] = $this->valider();

        if (!empty($errors)) {
            $this->render('bibliote/form', ['bib'=>$data,'errors'=>$errors,'mode'=>'ajouter']);
            return;
        }

        $this->model->creer($data['nom'], $data['prenom'], $data['email'],
                            $data['mdp'], (int)$data['code']);
        $this->redirect('?route=bibliote/liste&success=ajoute');
    }

    /** Formulaire modifier */
    public function modifierForm(): void
    {
        $this->requireAuth();
        $id  = trim($_GET['id'] ?? '');
        $bib = $this->model->getById($id);
        if (!$bib) $this->redirect('?route=bibliote/liste');

        $this->render('bibliote/form', ['bib'=>$bib,'errors'=>[],'mode'=>'modifier']);
    }

    /** Traitement modifier */
    public function modifier(): void
    {
        $this->requireAuth();
        $id = trim($_POST['id'] ?? '');
        [$data, $errors] = $this->valider(false);

        if (!empty($errors)) {
            $bib = array_merge(['ID_BIBLIOTECAIRE'=>$id], $data);
            $this->render('bibliote/form', ['bib'=>$bib,'errors'=>$errors,'mode'=>'modifier']);
            return;
        }

        $this->model->modifier($id, $data['nom'], $data['prenom'], $data['email'],
                               !empty($data['mdp']) ? $data['mdp'] : null,
                               (int)$data['code']);
        $this->redirect('?route=bibliote/liste&success=modifie');
    }

    /** Supprimer */
    public function supprimer(): void
    {
        $this->requireAuth();
        $id = trim($_GET['id'] ?? '');
        if ($id) $this->model->supprimer($id);
        $this->redirect('?route=bibliote/liste&success=supprime');
    }

    private function valider(bool $mdpObligatoire = true): array
    {
        $data = [
            'nom'    => trim($_POST['nom']    ?? ''),
            'prenom' => trim($_POST['prenom'] ?? ''),
            'email'  => trim($_POST['email']  ?? ''),
            'mdp'    => trim($_POST['mot_de_passe'] ?? ''),
            'code'   => trim($_POST['code']   ?? '0'),
        ];
        $errors = [];
        if (empty($data['nom']))    $errors[] = 'Le nom est obligatoire.';
        if (empty($data['prenom'])) $errors[] = 'Le prénom est obligatoire.';
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';
        if ($mdpObligatoire && strlen($data['mdp']) < 8) $errors[] = 'Mot de passe ≥ 8 caractères.';
        return [$data, $errors];
    }
}
