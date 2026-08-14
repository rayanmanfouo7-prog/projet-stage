<?php
require_once __DIR__ . '/../../core/Database.php';

/**
 * Model QrCode — CRUD sur la table QR_CODE.
 * Un QR code = une URL + une œuvre + un timestamp.
 * La génération visuelle reste côté client (api.qrserver.com).
 */
class QrCode
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    /** QR actif d'une œuvre (le plus récent) */
    public function getActifParOeuvre(string $idOeuvre): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM QR_CODE
             WHERE OEUVRE_LITTTERAIRE = :id AND STATUT_QR_CODE = 'actif'
             ORDER BY DATE_GENERATION DESC
             LIMIT 1"
        );
        $stmt->execute([':id' => $idOeuvre]);
        return $stmt->fetch();
    }

    /** Tous les QR d'une œuvre */
    public function getAllParOeuvre(string $idOeuvre): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM QR_CODE
             WHERE OEUVRE_LITTTERAIRE = :id
             ORDER BY DATE_GENERATION DESC"
        );
        $stmt->execute([':id' => $idOeuvre]);
        return $stmt->fetchAll();
    }

    /** Tous les QR actifs avec info de l'œuvre (pour la galerie) */
    public function getTousActifs(): array
    {
        return $this->pdo->query(
            "SELECT q.*, o.TITRE_OEUVRE, o.AUTEUR_OEUVRE, c.NOM_CATEGORIE
             FROM QR_CODE q
             JOIN OEUVRE_LITERAIRE o ON o.OEUVRE_LITTTERAIRE = q.OEUVRE_LITTTERAIRE
             LEFT JOIN CATEGORIE c   ON c.ID_CATEGORIE = o.ID_CATEGORIE
             WHERE q.STATUT_QR_CODE = 'actif'
             ORDER BY q.DATE_GENERATION DESC"
        )->fetchAll();
    }

    /** Compter les QR actifs */
    public function countActifs(): int
    {
        return (int) $this->pdo->query(
            "SELECT COUNT(*) FROM QR_CODE WHERE STATUT_QR_CODE = 'actif'"
        )->fetchColumn();
    }

    /**
     * Générer (ou régénérer) un QR code pour une œuvre.
     * Désactive les anciens QR de la même œuvre, crée le nouveau.
     * Retourne l'ID du QR créé.
     */
    public function generer(string $idOeuvre, string $lienUrl): string
    {
        // Désactiver les anciens QR actifs de cette œuvre
        $stmt = $this->pdo->prepare(
            "UPDATE QR_CODE SET STATUT_QR_CODE = 'inactif', DATE_MODIFICATION = :now
             WHERE OEUVRE_LITTTERAIRE = :id AND STATUT_QR_CODE = 'actif'"
        );
        $stmt->execute([':now' => time(), ':id' => $idOeuvre]);

        // Créer le nouveau
        $idQr = uniqid('QR_', true);
        $stmt = $this->pdo->prepare(
            "INSERT INTO QR_CODE
               (ID_QR_CODE, OEUVRE_LITTTERAIRE, LIEN_URL, DATE_GENERATION, STATUT_QR_CODE)
             VALUES (:id, :oeuvre, :url, :now, 'actif')"
        );
        $stmt->execute([
            ':id'     => $idQr,
            ':oeuvre' => $idOeuvre,
            ':url'    => $lienUrl,
            ':now'    => time(),
        ]);

        return $idQr;
    }

    /** Supprimer tous les QR d'une œuvre */
    public function supprimerParOeuvre(string $idOeuvre): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM QR_CODE WHERE OEUVRE_LITTTERAIRE = :id"
        );
        return $stmt->execute([':id' => $idOeuvre]);
    }
}
