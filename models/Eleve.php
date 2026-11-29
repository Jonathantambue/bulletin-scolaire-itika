<?php
/**
 * Modèle Élève - Version Finale Optimisée
 * Sécurisée, stable et compatible avec toutes tes fonctionnalités actuelles.
 */

class Eleve {
    private $db;
    private $table = "eleves";

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // --- LECTURE ---
    public function find($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => (int)$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function findByMatricule($matricule) {
        $sql = "SELECT * FROM {$this->table} WHERE matricule = :matricule LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':matricule' => $matricule]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // --- ÉCRITURE ---
    public function create(array $data): bool {
        try {
            // Vérification stricte
            if (empty($data['matricule']) || empty($data['classe_id'])) return false;

            $sql = "INSERT INTO {$this->table} (matricule, password, nom, postnom, prenom, sexe, classe_id, annee_scolaire_id) 
                    VALUES (:matricule, :password, :nom, :postnom, :prenom, :sexe, :classe_id, :annee_id)";
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':matricule' => $data['matricule'],
                ':password'  => password_hash($data['password'] ?? '123456', PASSWORD_DEFAULT),
                ':nom'       => trim($data['nom'] ?? ''),
                ':postnom'   => trim($data['postnom'] ?? ''),
                ':prenom'    => trim($data['prenom'] ?? ''),
                ':sexe'      => $data['sexe'] ?? 'M',
                ':classe_id' => (int)$data['classe_id'],
                ':annee_id'  => (int)($data['annee_id'] ?? 0) // Ajout de sécurité ici
            ]);
        } catch (PDOException $e) {
            error_log("Erreur inscription élève: " . $e->getMessage());
            return false;
        }
    }

    // --- REQUÊTES COMPLEXES ---
    public function getProfileWithClasse($eleve_id) {
        $sql = "SELECT e.*, c.nom_classe, o.nom_option, p.nom_promotion 
                FROM {$this->table} e
                LEFT JOIN classes c ON e.classe_id = c.id
                LEFT JOIN options_etudes o ON c.option_id = o.id
                LEFT JOIN promotions p ON c.promotion_id = p.id
                WHERE e.id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => (int)$eleve_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * CORRECTION CRUCIALE : Cette méthode est celle utilisée pour afficher les élèves.
     * Si l'élève ne s'affiche pas, c'est souvent ici que ça bloque.
     */
    public function getByClasseAndAnnee($classe_id, $annee_id) {
        // Nous n'utilisons plus de jointure forcée pour ne pas exclure les nouveaux élèves
        $sql = "SELECT * FROM {$this->table} 
                WHERE classe_id = :classe_id 
                AND annee_scolaire_id = :annee_id
                ORDER BY nom ASC, postnom ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':classe_id' => (int)$classe_id, 
            ':annee_id'  => (int)$annee_id
        ]);
        
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result ?: [];
    }

    // --- STATISTIQUES ---
    public function countAll() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM {$this->table}");
        return (int)$stmt->fetchColumn();
    }
}