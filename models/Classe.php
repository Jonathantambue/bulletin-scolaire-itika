<?php

class Classe {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create(array $data): bool {
        try {
            $sql = "INSERT INTO classes (nom_classe, promotion_id, option_id) VALUES (:nom, :promo, :option)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':nom'    => $data['nom_classe'],
                ':promo'  => $data['promotion_id'] ?? 1,
                ':option' => $data['option_id'] ?? 1
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function getAllClassesWithDetails(): array {
        try {
            $sql = "SELECT c.*, 
                           IFNULL(p.nom_promotion, 'N/A') as nom_promotion, 
                           IFNULL(o.nom_option, 'N/A') as nom_option,
                           o.code_option
                    FROM classes c
                    LEFT JOIN promotions p ON c.promotion_id = p.id
                    LEFT JOIN options_etudes o ON c.option_id = o.id
                    ORDER BY p.id ASC, o.id ASC, c.nom_classe ASC";
            return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            return [];
        }
    }

    public function countPromotions(): int { return $this->getCount('promotions'); }
    public function countClasses(): int    { return $this->getCount('classes'); }
    public function countOptions(): int    { return $this->getCount('options_etudes'); }

    private function getCount(string $table): int {
        try {
            return (int)$this->db->query("SELECT COUNT(*) FROM $table")->fetchColumn();
        } catch (PDOException $e) {
            return 0;
        }
    }
}