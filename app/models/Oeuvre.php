<?php
require_once __DIR__ . '/../../core/Database.php';

/**
 * Model Oeuvre — CRUD complet sur la table `oeuvre`.
 */
class Oeuvre
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    /** Toutes les œuvres avec recherche optionnelle */
    public function getAll(string $search = ''): array
    {
        if ($search !== '') {
            $stmt = $this->pdo->prepare(
                "SELECT * FROM oeuvre
                 WHERE titre LIKE :s OR auteur LIKE :s OR genre LIKE :s
                 ORDER BY id DESC"
            );
            $stmt->execute([':s' => "%$search%"]);
        } else {
            $stmt = $this->pdo->query("SELECT * FROM oeuvre ORDER BY id DESC");
        }
        return $stmt->fetchAll();
    }

    /** Une œuvre par son ID */
    public function getById(int $id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM oeuvre WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /** Insertion */
    public function creer(array $data): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO oeuvre (titre, auteur, genre, parution, description, autre_oeuvre, themes)
             VALUES (:titre, :auteur, :genre, :parution, :description, :autre_oeuvre, :themes)"
        );
        return $stmt->execute([
            ':titre'        => $data['titre'],
            ':auteur'       => $data['auteur'],
            ':genre'        => $data['genre'],
            ':parution'     => $data['parution'],
            ':description'  => $data['description'],
            ':autre_oeuvre' => $data['autre_oeuvre'],
            ':themes'       => $data['themes'],
        ]);
    }

    /** Mise à jour */
    public function modifier(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE oeuvre SET
                titre        = :titre,
                auteur       = :auteur,
                genre        = :genre,
                parution     = :parution,
                description  = :description,
                autre_oeuvre = :autre_oeuvre,
                themes       = :themes
             WHERE id = :id"
        );
        return $stmt->execute([
            ':titre'        => $data['titre'],
            ':auteur'       => $data['auteur'],
            ':genre'        => $data['genre'],
            ':parution'     => $data['parution'],
            ':description'  => $data['description'],
            ':autre_oeuvre' => $data['autre_oeuvre'],
            ':themes'       => $data['themes'],
            ':id'           => $id,
        ]);
    }

    /** Suppression */
    public function supprimer(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM oeuvre WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    /** Nombre total */
    public function count(): int
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM oeuvre")->fetchColumn();
    }

    /** Genres distincts */
    public function getGenres(): array
    {
        return $this->pdo->query("SELECT DISTINCT genre FROM oeuvre ORDER BY genre")
                         ->fetchAll(PDO::FETCH_COLUMN);
    }
}
