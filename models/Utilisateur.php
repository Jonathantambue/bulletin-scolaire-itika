<?php
/**
 * Modèle Utilisateur - Gestion des requêtes SQL pour les Admins et Préfets
 */

class Utilisateur {
    private $db;
    private $table = "utilisateurs";

    /**
     * Le constructeur récupère automatiquement l'instance PDO unique
     */
    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Recherche un utilisateur par son identifiant (username) pour l'authentification
     * @param string $username
     * @return array|false
     */
    public function findByUsername($username) {
        $sql = "SELECT * FROM {$this->table} WHERE username = :username LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':username' => $username]);
        return $stmt->fetch();
    }

    /**
     * Recherche un utilisateur par son ID unique
     * @param int $id
     * @return array|false
     */
    public function find($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Crée un nouvel utilisateur (Admin ou Préfet) dans le système
     * @param array $data [username, password, nom_complet, role]
     * @return bool
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table} (username, password, nom_complet, role) 
                VALUES (:username, :password, :nom_complet, :role)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':username'   => $data['username'],
            ':password'   => $data['password'], // Doit déjà être haché par password_hash()
            ':nom_complet'=> $data['nom_complet'],
            ':role'       => $data['role']
        ]);
    }
}