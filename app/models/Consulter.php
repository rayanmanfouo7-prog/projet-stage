<?php
require_once __DIR__ . '/../../core/Database.php';

/**
 * Model Consulter — Traçabilité des consultations visiteur↔œuvre.
 * Enregistre automatiquement chaque accès à une fiche d'œuvre.
 */
class Consulter
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    /**
     * Enregistre une consultation (INSERT IGNORE si déjà consultée).
     * Appelé depuis OeuvreController::detail() si visiteur connecté.
     */
    public function enregistrer(string $idVisiteur, string $idOeuvre): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT IGNORE INTO CONSULTER
               (ID_VISITEUR_, OEUVRE_LITTTERAIRE, DATE_CONSULTATION)
             VALUES (:visiteur, :oeuvre, :now)"
        );
        $stmt->execute([
            ':visiteur' => $idVisiteur,
            ':oeuvre'   => $idOeuvre,
            ':now'      => time(),
        ]);
    }

    /** Historique des consultations d'un visiteur */
    public function getParVisiteur(string $idVisiteur): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT c.*, o.TITRE_OEUVRE, o.AUTEUR_OEUVRE, cat.NOM_CATEGORIE
             FROM CONSULTER c
             JOIN OEUVRE_LITERAIRE o ON o.OEUVRE_LITTTERAIRE = c.OEUVRE_LITTTERAIRE
             LEFT JOIN CATEGORIE cat ON cat.ID_CATEGORIE = o.ID_CATEGORIE
             WHERE c.ID_VISITEUR_ = :id
             ORDER BY c.DATE_CONSULTATION DESC"
        );
        $stmt->execute([':id' => $idVisiteur]);
        return $stmt->fetchAll();
    }

    /** Nombre de consultations d'une œuvre */
    public function countParOeuvre(string $idOeuvre): int
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM CONSULTER WHERE OEUVRE_LITTTERAIRE = :id"
        );
        $stmt->execute([':id' => $idOeuvre]);
        return (int) $stmt->fetchColumn();
    }

    /** Nombre total de consultations (pour dashboard) */
    public function countTotal(): int
    {
        return (int) $this->pdo->query(
            "SELECT COUNT(*) FROM CONSULTER"
        )->fetchColumn();
    }
}
