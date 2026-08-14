<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../models/OeuvreLiteraire.php';
require_once __DIR__ . '/../models/QrCode.php';
require_once __DIR__ . '/../models/Consulter.php';

/**
 * DashboardController — Page principale après connexion.
 * Statistiques issues des vraies tables du MCD.
 */
class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $pdo = Database::getInstance();

        try {
            $oeuvreModel   = new OeuvreLiteraire();
            $qrModel       = new QrCode();
            $consulterModel = new Consulter();

            $totalOeuvres   = $oeuvreModel->count();
            $totalQr        = $qrModel->countActifs();
            $totalVisiteurs = (int) $pdo->query("SELECT COUNT(*) FROM VISITEUR")->fetchColumn();
            $totalCategories = (int) $pdo->query("SELECT COUNT(*) FROM CATEGORIE")->fetchColumn();
            $totalConsultations = $consulterModel->countTotal();

            // 5 dernières œuvres avec catégorie
            $dernieresOeuvres = $pdo->query(
                "SELECT o.OEUVRE_LITTTERAIRE, o.TITRE_OEUVRE, o.AUTEUR_OEUVRE,
                        o.DATE_DE_PUBLICATION, c.NOM_CATEGORIE
                 FROM OEUVRE_LITERAIRE o
                 LEFT JOIN CATEGORIE c ON c.ID_CATEGORIE = o.ID_CATEGORIE
                 ORDER BY o.TITRE_OEUVRE DESC
                 LIMIT 5"
            )->fetchAll();

        } catch (PDOException $e) {
            // Tables pas encore créées — affiche des zéros
            $totalOeuvres       = 0;
            $totalQr            = 0;
            $totalVisiteurs     = 0;
            $totalCategories    = 0;
            $totalConsultations = 0;
            $dernieresOeuvres   = [];
        }

        $this->render('dashboard/index', [
            'totalOeuvres'       => $totalOeuvres,
            'totalQr'            => $totalQr,
            'totalVisiteurs'     => $totalVisiteurs,
            'totalCategories'    => $totalCategories,
            'totalConsultations' => $totalConsultations,
            'dernieresOeuvres'   => $dernieresOeuvres,
        ]);
    }
}
