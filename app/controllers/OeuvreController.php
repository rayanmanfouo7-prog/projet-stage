<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/OeuvreLiteraire.php';
require_once __DIR__ . '/../models/Categorie.php';
require_once __DIR__ . '/../models/Bibliotecaire.php';
require_once __DIR__ . '/../models/QrCode.php';
require_once __DIR__ . '/../models/Consulter.php';

/**
 * OeuvreController — CRUD complet sur OEUVRE_LITERAIRE (MCD aligné).
 */
class OeuvreController extends Controller
{
    private OeuvreLiteraire $model;
    private Categorie       $catModel;
    private Bibliotecaire   $bibModel;
    private QrCode          $qrModel;
    private Consulter       $consulterModel;

    public function __construct()
    {
        $this->model          = new OeuvreLiteraire();
        $this->catModel       = new Categorie();
        $this->bibModel       = new Bibliotecaire();
        $this->qrModel        = new QrCode();
        $this->consulterModel = new Consulter();
    }

    // ── Liste ─────────────────────────────────────────────
    public function liste(): void
    {
        $this->requireAuth();
        $search  = trim($_GET['q'] ?? '');
        $oeuvres = $this->model->getAll($search);

        $this->render('oeuvre/liste', [
            'oeuvres' => $oeuvres,
            'search'  => $search,
        ]);
    }

    // ── Détail (PUBLIC) ───────────────────────────────────
    public function detail(): void
    {
        $id     = trim($_GET['id'] ?? '');
        $oeuvre = $this->model->getById($id);

        if (!$oeuvre) {
            $this->redirect('?route=auth/login');
        }

        // Traçabilité si visiteur connecté
        $estConnecte = !empty($_SESSION['user']);
        if ($estConnecte) {
            $this->consulterModel->enregistrer($_SESSION['user']['id'], $id);
        }

        // QR actif
        $qr = $this->qrModel->getActifParOeuvre($id);

        $this->render('oeuvre/detail', [
            'oeuvre'      => $oeuvre,
            'estConnecte' => $estConnecte,
            'qr'          => $qr,
        ]);
    }

    // ── Formulaire ajout (GET) ────────────────────────────
    public function ajouterForm(): void
    {
        $this->requireAuth();
        $this->render('oeuvre/form', [
            'oeuvre'       => null,
            'errors'       => [],
            'mode'         => 'ajouter',
            'categories'   => $this->catModel->getAll(),
            'bibliotecaires' => $this->bibModel->getAll(),
        ]);
    }

    // ── Traitement ajout (POST) ───────────────────────────
    public function ajouter(): void
    {
        $this->requireAuth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('?route=oeuvre/ajouter');
        }

        [$data, $errors] = $this->validerFormulaire();

        // Gestion upload image
        $data['IMAGE_OEUVRE'] = $this->handleUpload();

        if (!empty($errors)) {
            $this->render('oeuvre/form', [
                'oeuvre'         => $data,
                'errors'         => $errors,
                'mode'           => 'ajouter',
                'categories'     => $this->catModel->getAll(),
                'bibliotecaires' => $this->bibModel->getAll(),
            ]);
            return;
        }

        $idOeuvre = $this->model->creer($data);

        // Générer le QR code automatiquement
        $lienUrl = BASE_URL . '?route=oeuvre/detail&id=' . $idOeuvre;
        $this->qrModel->generer($idOeuvre, $lienUrl);

        $this->redirect('?route=oeuvre/liste&success=ajoute');
    }

    // ── Formulaire modifier (GET) ─────────────────────────
    public function modifierForm(): void
    {
        $this->requireAuth();
        $id     = trim($_GET['id'] ?? '');
        $oeuvre = $this->model->getById($id);
        if (!$oeuvre) $this->redirect('?route=oeuvre/liste');

        $this->render('oeuvre/form', [
            'oeuvre'         => $oeuvre,
            'errors'         => [],
            'mode'           => 'modifier',
            'categories'     => $this->catModel->getAll(),
            'bibliotecaires' => $this->bibModel->getAll(),
        ]);
    }

    // ── Traitement modifier (POST) ────────────────────────
    public function modifier(): void
    {
        $this->requireAuth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('?route=oeuvre/liste');
        }

        $id = trim($_POST['id'] ?? '');
        [$data, $errors] = $this->validerFormulaire();

        // Image : garder l'ancienne si pas de nouvel upload
        $nouvelleImage = $this->handleUpload();
        $data['IMAGE_OEUVRE'] = $nouvelleImage;

        if (!empty($errors)) {
            $oeuvre = array_merge(['OEUVRE_LITTTERAIRE' => $id], $data);
            $this->render('oeuvre/form', [
                'oeuvre'         => $oeuvre,
                'errors'         => $errors,
                'mode'           => 'modifier',
                'categories'     => $this->catModel->getAll(),
                'bibliotecaires' => $this->bibModel->getAll(),
            ]);
            return;
        }

        $this->model->modifier($id, $data);

        // Régénérer le QR si URL a changé
        $lienUrl = BASE_URL . '?route=oeuvre/detail&id=' . $id;
        $this->qrModel->generer($id, $lienUrl);

        $this->redirect('?route=oeuvre/liste&success=modifie');
    }

    // ── Suppression ───────────────────────────────────────
    public function supprimer(): void
    {
        $this->requireAuth();
        $id = trim($_GET['id'] ?? '');
        if ($id !== '') {
            $this->model->supprimer($id); // CASCADE supprime QR_CODE + CONSULTER
        }
        $this->redirect('?route=oeuvre/liste&success=supprime');
    }

    // ── Validation commune ────────────────────────────────
    private function validerFormulaire(): array
    {
        $data = [
            'ID_CATEGORIE'       => trim($_POST['ID_CATEGORIE']       ?? ''),
            'ID_BIBLIOTECAIRE'   => trim($_POST['ID_BIBLIOTECAIRE']   ?? ''),
            'TITRE_OEUVRE'       => trim($_POST['TITRE_OEUVRE']       ?? ''),
            'AUTEUR_OEUVRE'      => trim($_POST['AUTEUR_OEUVRE']      ?? ''),
            'DATE_DE_PUBLICATION'=> (int) ($_POST['DATE_DE_PUBLICATION'] ?? 0),
            'RESUME'             => trim($_POST['RESUME']             ?? ''),
            'DESCRIPTION'        => trim($_POST['DESCRIPTION']        ?? ''),
            'AUTRES_OEUVRES'     => trim($_POST['AUTRES_OEUVRES']     ?? ''),
            'IMAGE_OEUVRE'       => null,
        ];

        $errors = [];
        if (empty($data['TITRE_OEUVRE']))  $errors[] = 'Le titre est obligatoire.';
        if (empty($data['AUTEUR_OEUVRE'])) $errors[] = 'L\'auteur est obligatoire.';
        if (empty($data['ID_CATEGORIE']))  $errors[] = 'La catégorie est obligatoire.';

        return [$data, $errors];
    }

    /**
     * Gère l'upload de l'image de couverture.
     * Retourne le chemin relatif ou null si pas d'upload.
     */
    private function handleUpload(): ?string
    {
        if (empty($_FILES['IMAGE_OEUVRE']['tmp_name'])) return null;

        $file    = $_FILES['IMAGE_OEUVRE'];
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        $finfo   = finfo_open(FILEINFO_MIME_TYPE);
        $mime    = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowed, true)) return null;
        if ($file['size'] > 2 * 1024 * 1024) return null; // 2 Mo max

        $ext     = pathinfo($file['name'], PATHINFO_EXTENSION);
        $name    = uniqid('img_', true) . '.' . strtolower($ext);
        $destDir = __DIR__ . '/../../public/assets/uploads/oeuvres/';

        if (!is_dir($destDir)) mkdir($destDir, 0755, true);

        if (move_uploaded_file($file['tmp_name'], $destDir . $name)) {
            return 'assets/uploads/oeuvres/' . $name;
        }
        return null;
    }
}
