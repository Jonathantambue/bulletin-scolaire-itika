<?php
/**
 * Classe de connexion à la Base de Données - Singleton PDO
 */

class Database {
    // Configuration de la base de données sous XAMPP
    private static $host = "localhost";
    private static $db_name = "itika_bulletin_db";
    private static $username = "root";
    private static $password = ""; // Par défaut vide sous XAMPP
    private static $instance = null; // Contiendra l'unique instance PDO

    /**
     * Constructeur privé pour empêcher la création d'instances multiples via "new"
     */
    private function __construct() {}

    /**
     * Méthode Statique pour récupérer l'unique connexion PDO
     * @return PDO
     */
    public static function getInstance() {
        if (self::$instance === null) {
            try {
                // Configuration des options PDO pour la sécurité et la gestion des erreurs
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Active les alertes en cas de bug SQL
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Récupère les données sous forme de tableau associatif
                    PDO::ATTR_EMULATE_PREPARES => false, // Utilise les vraies requêtes préparées pour bloquer les injections SQL
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4" // Force l'encodage UTF-8 (pour gérer les accents et caractères spéciaux)
                ];

                // Création de la connexion
                self::$instance = new PDO(
                    "mysql:host=" . self::$host . ";dbname=" . self::$db_name . ";charset=utf8mb4",
                    self::$username,
                    self::$password,
                    $options
                );
                
            } catch (PDOException $e) {
                // Si la connexion échoue, on arrête tout et on affiche le message d'erreur
                die("Erreur de connexion à la base de données de l'ITIKA : " . $e->getMessage());
            }
        }
        
        return self::$instance;
    }
}