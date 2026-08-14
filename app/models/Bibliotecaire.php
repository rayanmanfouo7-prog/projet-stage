<?php
require_once __DIR__ . '/../../core/Database.php';

/**
 * Model Bibliotecaire — CRUD sur la table BIBLIOTECAIRE.
 * Gestion par l'administrateur uniquement.
 */
class Bibliotecaire
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    /** Tous les bibliothécaires */
    public function getAll(): array
    {
        return $this->pdo
            ->query("SELECT ID_BIBLIOTECAIRE, NOM, PRENOM, ADDRESSE_MAIL, CODE_BIBLIOTHECAIRE
                     FROM BIBLIOTECAIRE ORDER BY NOM ASC")
            ->fetchAll();
    }

    /** Un bibliothécaire par ID */
    public function getById(string $id): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM BIBLIOTECAIRE WHERE ID_BIBLIOTECAIRE = :id LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /** Trouver par email */
    public function findByEmail(string $email): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM BIBLIOTECAIRE WHERE ADDRESSE_MAIL = :email LIMIT 1"
        );
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    /** Authentification bibliothécaire */
    public function authentifier(string $email, string $mdp): array|false
    {
        $bib = $this->findByEmail($email);
        if (!$bib) return false;
        if (!password_verify($mdp, $bib['MOT_DE_PASSE'])) return false;
        return $bib;
    }

    /** Créer un bibliothécaire, retourne l'ID */
    public function creer(string $nom, string $prenom, string $email,
                          string $mdp, int $code = 0): string
    {
        $id   = uniqid('BIB_', true);
        $hash = password_hash($mdp, PASSWORD_BCRYPT);
        $stmt = $this->pdo->prepare(
            "INSERT INTO BIBLIOTECAIRE
               (ID_BIBLIOTECAIRE, NOM, PRENOM, ADDRESSE_MAIL, MOT_DE_PASSE, CODE_BIBLIOTHECAIRE)
             VALUES (:id, :nom, :prenom, :email, :mdp, :code)"
        );
        $stmt->execute([
            ':id'     => $id,
            ':nom'    => $nom,
            ':prenom' => $prenom,
            ':email'  => $email,
            ':mdp'    => $hash,
            ':code'   => $code,
        ]);
        return $id;
    }

    /** Modifier (MDP optionnel) */
    public function modifier(string $id, string $nom, string $prenom,
                             string $email, ?string $mdp, int $code): bool
    {
        if ($mdp !== null) {
            $hash = password_hash($mdp, PASSWORD_BCRYPT);
            $stmt = $this->pdo->prepare(
                "UPDATE BIBLIOTECAIRE SET NOM=:nom, PRENOM=:prenom,
                  ADDRESSE_MAIL=:email, MOT_DE_PASSE=:mdp, CODE_BIBLIOTHECAIRE=:code
                 WHERE ID_BIBLIOTECAIRE=:id"
            );
            return $stmt->execute([':nom'=>$nom,':prenom'=>$prenom,':email'=>$email,
                                   ':mdp'=>$hash,':code'=>$code,':id'=>$id]);
        }
        $stmt = $this->pdo->prepare(
            "UPDATE BIBLIOTECAIRE SET NOM=:nom, PRENOM=:prenom,
              ADDRESSE_MAIL=:email, CODE_BIBLIOTHECAIRE=:code
             WHERE ID_BIBLIOTECAIRE=:id"
        );
        return $stmt->execute([':nom'=>$nom,':prenom'=>$prenom,
                               ':email'=>$email,':code'=>$code,':id'=>$id]);
    }

    /** Supprimer */
    public function supprimer(string $id): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM BIBLIOTECAIRE WHERE ID_BIBLIOTECAIRE=:id"
        );
        return $stmt->execute([':id' => $id]);
    }

    /** Email déjà utilisé (hors ID courant) */
    public function emailExiste(string $email, string $exceptId = ''): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM BIBLIOTECAIRE
             WHERE ADDRESSE_MAIL=:email AND ID_BIBLIOTECAIRE != :id"
        );
        $stmt->execute([':email' => $email, ':id' => $exceptId]);
        return (bool) $stmt->fetchColumn();
    }
}
