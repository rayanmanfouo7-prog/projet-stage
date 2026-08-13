<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Database.php';

/**
 * DashboardController — Page principale après connexion.
 */
class DashboardController extends Controller
{
    public function index(): void
    {
        // Redirige vers login si non connecté
        $this->requireAuth();

        $pdo = Database::getInstance();

        // ── Statistiques (table oeuvre peut ne pas encore exister → on protège) ──
        try {
            $totalOeuvres   = $pdo->query("SELECT COUNT(*) FROM oeuvre")->fetchColumn()              ?? 0;
            $totalQr        = $pdo->query("SELECT COUNT(*) FROM oeuvre WHERE qr_code IS NOT NULL")->fetchColumn() ?? 0;
            $totalGenres    = $pdo->query("SELECT COUNT(DISTINCT genre) FROM oeuvre")->fetchColumn() ?? 0;
            $stmt           = $pdo->query("SELECT id, titre, auteur, genre, parution FROM oeuvre ORDER BY id DESC LIMIT 5");
            $dernieresOeuvres = $stmt->fetchAll();
        } catch (PDOException) {
            $totalOeuvres     = 0;
            $totalQr          = 0;
            $totalGenres      = 0;
            $dernieresOeuvres = [];
        }

        $totalVisiteurs = $pdo->query("SELECT COUNT(*) FROM visiteur")->fetchColumn() ?? 0;

        $this->render('dashboard/index', [
            'totalOeuvres'     => $totalOeuvres,
            'totalQr'          => $totalQr,
            'totalVisiteurs'   => $totalVisiteurs,
            'totalGenres'      => $totalGenres,
            'dernieresOeuvres' => $dernieresOeuvres,
        ]);
    }
}
