<?php
/**
 * Modèle OptionEtude - Gestion des options scolaires
 * Version finale optimisée pour la lecture et l'insertion
 */

class OptionEtude {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Récupère toutes les options configurées
     * @return array
     */
    public function getAll(): array {
        try {
            $query = $this->db->query("SELECT * FROM options_etudes ORDER BY nom_option ASC");
            return $query->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            error_log("Erreur récupération options: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Ajoute une nouvelle option
     * @param array $data
     * @return bool
     */
    public function create(array $data): bool {
        try {
            // Insertion sécurisée
            $sql = "INSERT INTO options_etudes (nom_option) VALUES (:nom)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':nom' => trim($data['nom_option'])
            ]);
        } catch (PDOException $e) {
            error_log("Erreur insertion option: " . $e->getMessage());
            return false;
        }
    }
}