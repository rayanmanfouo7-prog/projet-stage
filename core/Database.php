<?php
/**
 * Classe Database — Singleton PDO
 * Fournit une connexion unique à la base de données dans tout le projet.
 */
class Database
{
    private static ?PDO $instance = null;

    private function __construct() {}
    private function __clone() {}

    /**
     * Retourne l'instance PDO (crée si nécessaire)
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                // En production, loguer l'erreur sans l'afficher
                die(json_encode(['error' => 'Connexion à la base de données impossible.']));
            }
        }
        return self::$instance;
    }
}
