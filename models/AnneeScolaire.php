<?php
// Créer ce fichier dans models/AnneeScolaire.php
class AnneeScolaire {
    public function create($data) {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO annees_scolaires (libelle) VALUES (?)");
        return $stmt->execute([$data['libelle']]);
    }
    
    public function getAll() {
        return Database::getInstance()->query("SELECT * FROM annees_scolaires")->fetchAll(PDO::FETCH_ASSOC);
    }
}