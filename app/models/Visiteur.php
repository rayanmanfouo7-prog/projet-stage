<?php
require_once __DIR__ . '/../../core/Database.php';

/**
 * Model Visiteur
 * Toutes les interactions avec la table `visiteur` passent ici.
 */
class Visiteur
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    /**
     * Trouve un visiteur par son adresse mail
     */
    public function findByEmail(string $email): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM visiteur WHERE ADDRESSE_MAIL = :email LIMIT 1"
        );
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    /**
     * Vérifie si un email est déjà utilisé
     */
    public function emailExiste(string $email): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM visiteur WHERE ADDRESSE_MAIL = :email"
        );
        $stmt->execute([':email' => $email]);
        return (bool) $stmt->fetchColumn();
    }

    /**
     * Crée un nouveau visiteur
     * Le mot de passe est hashé avec password_hash (bcrypt)
     */
    public function creer(string $nom, string $prenom, string $email, string $motDePasse): bool
    {
        $id   = uniqid('VIS_', true); // ID unique
        $hash = password_hash($motDePasse, PASSWORD_BCRYPT);

        $stmt = $this->pdo->prepare(
            "INSERT INTO visiteur (ID_VISITEUR_, NOM, PRENOM, ADDRESSE_MAIL, MOT_DE_PASSE)
             VALUES (:id, :nom, :prenom, :email, :mdp)"
        );

        return $stmt->execute([
            ':id'     => $id,
            ':nom'    => $nom,
            ':prenom' => $prenom,
            ':email'  => $email,
            ':mdp'    => $hash,
        ]);
    }

    /**
     * Met à jour le profil d'un visiteur.
     * Si $motDePasse est null, on ne touche pas au hash existant.
     */
    public function mettreAJour(string $id, string $nom, string $prenom, string $email, ?string $motDePasse = null): bool
    {
        if ($motDePasse !== null) {
            $hash = password_hash($motDePasse, PASSWORD_BCRYPT);
            $stmt = $this->pdo->prepare(
                "UPDATE visiteur SET NOM=:nom, PRENOM=:prenom, ADDRESSE_MAIL=:email, MOT_DE_PASSE=:mdp
                 WHERE ID_VISITEUR_=:id"
            );
            return $stmt->execute([':nom'=>$nom,':prenom'=>$prenom,':email'=>$email,':mdp'=>$hash,':id'=>$id]);
        } else {
            $stmt = $this->pdo->prepare(
                "UPDATE visiteur SET NOM=:nom, PRENOM=:prenom, ADDRESSE_MAIL=:email
                 WHERE ID_VISITEUR_=:id"
            );
            return $stmt->execute([':nom'=>$nom,':prenom'=>$prenom,':email'=>$email,':id'=>$id]);
        }
    }

    /**
     * Vérifie les identifiants : retourne le visiteur si OK, false sinon
     */
    public function authentifier(string $email, string $motDePasse): array|false
    {
        $visiteur = $this->findByEmail($email);

        if (!$visiteur) {
            return false;
        }

        if (!password_verify($motDePasse, $visiteur['MOT_DE_PASSE'])) {
            return false;
        }

        return $visiteur;
    }
}
