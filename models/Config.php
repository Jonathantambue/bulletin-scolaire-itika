<?php
/**
 * Modèle Configuration - Gestion des paramètres globaux du système ITIKA
 * Version optimisée pour éviter les erreurs de type (Integer)
 */

class Config {
    private $db;
    private $table = "configurations";

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Récupère l'ID de l'année scolaire active.
     * GARANTIE : Retourne toujours un entier >= 1.
     */
    public function getActiveAnneeId() {
        try {
            $sql = "SELECT valeur FROM {$this->table} WHERE cle = 'annee_scolaire_active' LIMIT 1";
            $stmt = $this->db->query($sql);
            $res = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Si trouvé, on force l'entier. Si non trouvé, on retourne 1 (par défaut)
            $id = ($res && isset($res['valeur'])) ? (int)$res['valeur'] : 1;
            
            return ($id > 0) ? $id : 1;
        } catch (Exception $e) {
            return 1; // Sécurité : on renvoie 1 en cas d'erreur BDD
        }
    }

    /**
     * Récupère le libellé de l'année active
     */
    public function getAnneeActive() {
        try {
            $sql = "SELECT valeur FROM {$this->table} WHERE cle = 'annee_scolaire_active' LIMIT 1";
            $stmt = $this->db->query($sql);
            $res = $stmt->fetch(PDO::FETCH_ASSOC);
            return $res ? $res['valeur'] : 'Année non définie';
        } catch (Exception $e) {
            return date('Y') . '-' . (date('Y') + 1);
        }
    }

    /**
     * Récupère toutes les configurations sous forme de tableau associatif
     */
    public function getAll() {
        try {
            $sql = "SELECT cle, valeur FROM {$this->table}";
            $query = $this->db->query($sql);
            $raw = $query ? $query->fetchAll(PDO::FETCH_ASSOC) : [];
            
            $configs = [];
            foreach ($raw as $row) {
                $configs[$row['cle']] = $row['valeur'];
            }
            return $configs;
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Met à jour une configuration de manière sécurisée
     */
    public function update($cle, $valeur) {
        try {
            $sql = "UPDATE {$this->table} SET valeur = :valeur WHERE cle = :cle";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':valeur' => $valeur,
                ':cle'    => $cle
            ]);
        } catch (Exception $e) {
            return false;
        }
    }
}