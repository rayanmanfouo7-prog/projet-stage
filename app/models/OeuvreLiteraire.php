<?php
require_once __DIR__ . '/../../core/Database.php';

/**
 * Model OeuvreLiteraire
 * CRUD sur la table OEUVRE_LITERAIRE (aligné sur le MCD).
 * PK : OEUVRE_LITTTERAIRE (varchar, uniqid 'OEU_')
 * Jointures : CATEGORIE, BIBLIOTECAIRE, QR_CODE
 */
class OeuvreLiteraire
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    // ── Lecture ────────────────────────────────────────────

    /** Toutes les œuvres avec catégorie et bibliothécaire joints */
    public function getAll(string $search = ''): array
    {
        $sql = "SELECT o.*,
                       c.NOM_CATEGORIE,
                       b.NOM   AS BIB_NOM,
                       b.PRENOM AS BIB_PRENOM,
                       (SELECT COUNT(*) FROM QR_CODE q
                        WHERE q.OEUVRE_LITTTERAIRE = o.OEUVRE_LITTTERAIRE
                          AND q.STATUT_QR_CODE = 'actif') AS NB_QR
                FROM OEUVRE_LITERAIRE o
                LEFT JOIN CATEGORIE c   ON c.ID_CATEGORIE    = o.ID_CATEGORIE
                LEFT JOIN BIBLIOTECAIRE b ON b.ID_BIBLIOTECAIRE = o.ID_BIBLIOTECAIRE";

        if ($search !== '') {
            $sql .= " WHERE o.TITRE_OEUVRE LIKE :s
                         OR o.AUTEUR_OEUVRE LIKE :s
                         OR c.NOM_CATEGORIE LIKE :s";
            $sql .= " ORDER BY o.TITRE_OEUVRE ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':s' => "%$search%"]);
        } else {
            $sql .= " ORDER BY o.TITRE_OEUVRE ASC";
            $stmt = $this->pdo->query($sql);
        }
        return $stmt->fetchAll();
    }

    /** Une œuvre par sa PK */
    public function getById(string $id): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT o.*,
                    c.NOM_CATEGORIE,
                    c.DESCRIPTION_CATEGORIE,
                    b.NOM   AS BIB_NOM,
                    b.PRENOM AS BIB_PRENOM
             FROM OEUVRE_LITERAIRE o
             LEFT JOIN CATEGORIE c     ON c.ID_CATEGORIE      = o.ID_CATEGORIE
             LEFT JOIN BIBLIOTECAIRE b ON b.ID_BIBLIOTECAIRE  = o.ID_BIBLIOTECAIRE
             WHERE o.OEUVRE_LITTTERAIRE = :id
             LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /** Dernières œuvres ajoutées (pour dashboard) */
    public function getDernieres(int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT o.OEUVRE_LITTTERAIRE, o.TITRE_OEUVRE, o.AUTEUR_OEUVRE,
                    o.DATE_DE_PUBLICATION, c.NOM_CATEGORIE
             FROM OEUVRE_LITERAIRE o
             LEFT JOIN CATEGORIE c ON c.ID_CATEGORIE = o.ID_CATEGORIE
             ORDER BY o.ROWID DESC
             LIMIT :lim"
        );
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Comptage total */
    public function count(): int
    {
        return (int) $this->pdo->query(
            "SELECT COUNT(*) FROM OEUVRE_LITERAIRE"
        )->fetchColumn();
    }

    // ── Écriture ───────────────────────────────────────────

    /** Créer une nouvelle œuvre, retourne la PK générée */
    public function creer(array $data): string
    {
        $id = uniqid('OEU_', true);

        $stmt = $this->pdo->prepare(
            "INSERT INTO OEUVRE_LITERAIRE
               (OEUVRE_LITTTERAIRE, ID_CATEGORIE, ID_BIBLIOTECAIRE,
                TITRE_OEUVRE, AUTEUR_OEUVRE, DATE_DE_PUBLICATION,
                RESUME, DESCRIPTION, AUTRES_OEUVRES, IMAGE_OEUVRE)
             VALUES
               (:id, :cat, :bib,
                :titre, :auteur, :parution,
                :resume, :desc, :autres, :image)"
        );
        $stmt->execute([
            ':id'      => $id,
            ':cat'     => $data['ID_CATEGORIE']      ?: null,
            ':bib'     => $data['ID_BIBLIOTECAIRE']  ?: null,
            ':titre'   => $data['TITRE_OEUVRE'],
            ':auteur'  => $data['AUTEUR_OEUVRE'],
            ':parution'=> $data['DATE_DE_PUBLICATION'] ?: null,
            ':resume'  => $data['RESUME']             ?: null,
            ':desc'    => $data['DESCRIPTION']        ?: null,
            ':autres'  => $data['AUTRES_OEUVRES']     ?: null,
            ':image'   => $data['IMAGE_OEUVRE']       ?: null,
        ]);

        return $id;
    }

    /** Modifier une œuvre existante */
    public function modifier(string $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE OEUVRE_LITERAIRE SET
               ID_CATEGORIE        = :cat,
               ID_BIBLIOTECAIRE    = :bib,
               TITRE_OEUVRE        = :titre,
               AUTEUR_OEUVRE       = :auteur,
               DATE_DE_PUBLICATION = :parution,
               RESUME              = :resume,
               DESCRIPTION         = :desc,
               AUTRES_OEUVRES      = :autres,
               IMAGE_OEUVRE        = COALESCE(:image, IMAGE_OEUVRE)
             WHERE OEUVRE_LITTTERAIRE = :id"
        );
        return $stmt->execute([
            ':cat'     => $data['ID_CATEGORIE']      ?: null,
            ':bib'     => $data['ID_BIBLIOTECAIRE']  ?: null,
            ':titre'   => $data['TITRE_OEUVRE'],
            ':auteur'  => $data['AUTEUR_OEUVRE'],
            ':parution'=> $data['DATE_DE_PUBLICATION'] ?: null,
            ':resume'  => $data['RESUME']             ?: null,
            ':desc'    => $data['DESCRIPTION']        ?: null,
            ':autres'  => $data['AUTRES_OEUVRES']     ?: null,
            ':image'   => $data['IMAGE_OEUVRE']       ?: null,
            ':id'      => $id,
        ]);
    }

    /** Supprimer une œuvre (CASCADE supprime QR_CODE et CONSULTER) */
    public function supprimer(string $id): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM OEUVRE_LITERAIRE WHERE OEUVRE_LITTTERAIRE = :id"
        );
        return $stmt->execute([':id' => $id]);
    }
}
