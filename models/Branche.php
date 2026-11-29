<?php
/**
 * Modèle Branche - Gestion des cours et matières scolaires de l'ITIKA
 */

class Branche {
    private $db;
    private $table = "branches";

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Récupère toutes les branches d'études triées par leur ordre d'affichage officiel
     * @return array
     */
    public function getAll() {
        // Le tri par ID ou par un champ 'ordre' permet de respecter la catégorisation du bulletin officiel
        $sql = "SELECT * FROM {$this->table} ORDER BY id ASC";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Recherche les configurations et maxima d'une branche spécifique par son ID
     * @param int $id
     * @return array|false
     */
    public function find($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
}