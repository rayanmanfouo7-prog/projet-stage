<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/OeuvreLiteraire.php';
require_once __DIR__ . '/../models/QrCode.php';

/**
 * QrcodeController — Galerie et génération de QR codes.
 * Utilise api.qrserver.com pour l'image (côté client).
 * Les métadonnées QR sont stockées en DB (table QR_CODE).
 */
class QrcodeController extends Controller
{
    private OeuvreLiteraire $oeuvreModel;
    private QrCode          $qrModel;

    public function __construct()
    {
        $this->oeuvreModel = new OeuvreLiteraire();
        $this->qrModel     = new QrCode();
    }

    /** Galerie de tous les QR actifs */
    public function index(): void
    {
        $this->requireAuth();
        $qrCodes = $this->qrModel->getTousActifs();
        $this->render('qrcode/index', ['qrCodes' => $qrCodes]);
    }

    /** Générer / afficher le QR d'une œuvre */
    public function generer(): void
    {
        $this->requireAuth();
        $id     = trim($_GET['id'] ?? '');
        $oeuvre = $this->oeuvreModel->getById($id);

        if (!$oeuvre) $this->redirect('?route=qrcode');

        // URL encodée dans le QR
        $urlFiche = BASE_URL . '?route=oeuvre/detail&id=' . $oeuvre['OEUVRE_LITTTERAIRE'];

        // Récupérer le QR actif en DB (créé à l'enregistrement de l'œuvre)
        $qr = $this->qrModel->getActifParOeuvre($id);

        // Si pas encore de QR en DB → en créer un maintenant
        if (!$qr) {
            $this->qrModel->generer($id, $urlFiche);
            $qr = $this->qrModel->getActifParOeuvre($id);
        }

        $this->render('qrcode/generer', [
            'oeuvre'   => $oeuvre,
            'qr'       => $qr,
            'urlFiche' => $urlFiche,
        ]);
    }

    /** Régénère un nouveau QR (invalide l'ancien) */
    public function regenerer(): void
    {
        $this->requireAuth();
        $id     = trim($_GET['id'] ?? '');
        $oeuvre = $this->oeuvreModel->getById($id);

        if (!$oeuvre) $this->redirect('?route=qrcode');

        $urlFiche = BASE_URL . '?route=oeuvre/detail&id=' . $id;
        $this->qrModel->generer($id, $urlFiche);

        $this->redirect('?route=qrcode/generer&id=' . $id . '&success=regenere');
    }
}
