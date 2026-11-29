<?php


/**
 * Modèle Note - Version Finale Optimisée
 * Sécurisé contre les valeurs NULL, calculs robustes.
 */

class Note {
    private $db;
    private $table = "notes";

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Récupère les notes en forçant 0 si la valeur est NULL (évite les bugs de calcul)
     */
    public function getNotesByEleveAndAnnee($eleve_id, $annee_id) {
        $sql = "SELECT b.id as branche_id, b.nom_branche, b.max_tj_semestre, b.max_ex_semestre,
                       IFNULL(n.p1, 0) as p1, IFNULL(n.p2, 0) as p2, IFNULL(n.ex_sem1, 0) as ex_sem1, 
                       IFNULL(n.p3, 0) as p3, IFNULL(n.p4, 0) as p4, IFNULL(n.ex_sem2, 0) as ex_sem2, 
                       n.rep_pourcentage, n.rep_signature
                FROM branches b
                JOIN eleves e ON e.id = :eleve_id
                LEFT JOIN {$this->table} n ON n.branche_id = b.id 
                       AND n.eleve_id = e.id 
                       AND n.annee_scolaire_id = :annee_id
                WHERE b.classe_id = e.classe_id
                ORDER BY b.id ASC";
                
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':eleve_id' => (int)$eleve_id, ':annee_id' => (int)$annee_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Calcule le bulletin proprement. Les calculs sont faits sur des float.
     */
    public function getBulletinData($eleve_id, $annee_id) {
        $notes = $this->getNotesByEleveAndAnnee($eleve_id, $annee_id);
        
        $bulletin = [];
        $total_general = 0;
        $max_general = 0;

        foreach ($notes as $n) {
            $somme_eleve = (float)($n['p1'] + $n['p2'] + $n['ex_sem1'] + $n['p3'] + $n['p4'] + $n['ex_sem2']);
            $max_branche = (float)(($n['max_tj_semestre'] * 4) + ($n['max_ex_semestre'] * 2)); 
            
            $bulletin[] = [
                'nom_branche'     => $n['nom_branche'],
                'max'             => $max_branche,
                'total_obtenu'    => $somme_eleve,
                'p1' => $n['p1'], 'p2' => $n['p2'], 'ex_sem1' => $n['ex_sem1'],
                'p3' => $n['p3'], 'p4' => $n['p4'], 'ex_sem2' => $n['ex_sem2'],
                'rep_pourcentage' => $n['rep_pourcentage'],
                'rep_signature'   => $n['rep_signature']
            ];
            
            $total_general += $somme_eleve;
            $max_general += $max_branche;
        }
        
        return [
            'details'           => $bulletin,
            'total_general'     => $total_general,
            'max_general'       => $max_general,
            'pourcentage_final' => ($max_general > 0) ? ($total_general / $max_general) * 100 : 0
        ];
    }

    public function saveNotesBatch($eleve_id, $annee_id, array $notes_data) {
        try {
            $sql = "INSERT INTO {$this->table} (eleve_id, annee_scolaire_id, branche_id, p1, p2, ex_sem1, p3, p4, ex_sem2, rep_pourcentage, rep_signature) 
                    VALUES (:eid, :aid, :bid, :p1, :p2, :ex1, :p3, :p4, :ex2, :rp, :rs)
                    ON DUPLICATE KEY UPDATE 
                    p1=VALUES(p1), p2=VALUES(p2), ex_sem1=VALUES(ex_sem1), 
                    p3=VALUES(p3), p4=VALUES(p4), ex_sem2=VALUES(ex_sem2),
                    rep_pourcentage=VALUES(rep_pourcentage), rep_signature=VALUES(rep_signature)";
            
            $stmt = $this->db->prepare($sql);
            foreach ($notes_data as $bid => $n) {
                $stmt->execute([
                    ':eid' => (int)$eleve_id, 
                    ':aid' => (int)$annee_id, 
                    ':bid' => (int)$bid,
                    ':p1'  => ($n['p1'] ?? null),
                    ':p2'  => ($n['p2'] ?? null),
                    ':ex1' => ($n['ex_sem1'] ?? null),
                    ':p3'  => ($n['p3'] ?? null),
                    ':p4'  => ($n['p4'] ?? null),
                    ':ex2' => ($n['ex_sem2'] ?? null),
                    ':rp'  => ($n['rep_pourcentage'] ?? null),
                    ':rs'  => ($n['rep_signature'] ?? null)
                ]);
            }
            return true;
        } catch (PDOException $e) { 
            return false; 
        }
    }

    public function countBulletins() {
        $sql = "SELECT COUNT(DISTINCT eleve_id) FROM {$this->table}";
        return $this->db->query($sql)->fetchColumn();
    }
}