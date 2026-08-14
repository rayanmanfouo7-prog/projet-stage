<?php
require_once __DIR__ . '/../../core/Database.php';

/**
 * Model Categorie — CRUD sur la table CATEGORIE.
 */
class Categorie
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    /** Toutes les catégories ordonnées */
    public function getAll(): array
    {
        return $this->pdo
            ->query("SELECT * FROM CATEGORIE ORDER BY NOM_CATEGORIE ASC")
            ->fetchAll();
    }

    /** Catégorie par ID */
    public function getById(string $id): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM CATEGORIE WHERE ID_CATEGORIE = :id LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /** Créer une catégorie */
    public function creer(string $nom, string $description = ''): string
    {
        $id = 'CAT_' . uniqid('', true);
        $stmt = $this->pdo->prepare(
            "INSERT INTO CATEGORIE (ID_CATEGORIE, NOM_CATEGORIE, DESCRIPTION_CATEGORIE)
             VALUES (:id, :nom, :desc)"
        );
        $stmt->execute([':id' => $id, ':nom' => $nom, ':desc' => $description]);
        return $id;
    }

    /** Modifier */
    public function modifier(string $id, string $nom, string $description): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE CATEGORIE SET NOM_CATEGORIE=:nom, DESCRIPTION_CATEGORIE=:desc
             WHERE ID_CATEGORIE=:id"
        );
        return $stmt->execute([':nom' => $nom, ':desc' => $description, ':id' => $id]);
    }

    /** Supprimer */
    public function supprimer(string $id): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM CATEGORIE WHERE ID_CATEGORIE=:id"
        );
        return $stmt->execute([':id' => $id]);
    }
}
