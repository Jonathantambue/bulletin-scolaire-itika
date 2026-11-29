<?php
class BulletinController {
    public function __construct() {
        App::authCheck();
    }

    public function voir($eleve_id, $annee_id) {
        $eleve_id = (int)$eleve_id;
        $annee_id = (int)$annee_id;

        $eleveModel = new Eleve();
        $noteModel = new Note();
        $configModel = new Config();

        $data['eleve'] = $eleveModel->getProfileWithClasse($eleve_id);
        if (!$data['eleve']) die("Élève introuvable.");

        $configs = $configModel->getAll();
        $notesRaw = $noteModel->getNotesByEleveAndAnnee($eleve_id, $annee_id);

        $totalMaxGeneral = 0;
        $totalObtenuSem1 = 0;
        $totalObtenuSem2 = 0;
        $fichesBulletins = [];

        foreach ($notesRaw as $note) {
            // Calculs basés sur les colonnes réelles de Note.php (p1, p2, ex_sem1, etc.)
            $maxSem = (float)($note['max_tj_semestre'] ?? 0) + (float)($note['max_ex_semestre'] ?? 0);
            $maxAnnuel = $maxSem * 2;
            
            $totSem1 = (float)($note['p1'] ?? 0) + (float)($note['p2'] ?? 0) + (float)($note['ex_sem1'] ?? 0);
            $totSem2 = (float)($note['p3'] ?? 0) + (float)($note['p4'] ?? 0) + (float)($note['ex_sem2'] ?? 0);
            
            $totalObtenuSem1 += $totSem1;
            $totalObtenuSem2 += $totSem2;

            $tg = $totSem1 + $totSem2;

            $fichesBulletins[] = [
                'nom_branche' => $note['nom_branche'],
                'max_annuel'  => $maxAnnuel,
                'p1' => $note['p1'], 'p2' => $note['p2'], 'ex_sem1' => $note['ex_sem1'], 'tot_sem1' => $totSem1,
                'p3' => $note['p3'], 'p4' => $note['p4'], 'ex_sem2' => $note['ex_sem2'], 'tot_sem2' => $totSem2,
                'tg' => $tg
            ];
            $totalMaxGeneral += $maxAnnuel;
        }

        $data['fiches'] = $fichesBulletins;
        $data['total_max_general'] = $totalMaxGeneral;
        $data['grand_total_obtenu'] = $totalObtenuSem1 + $totalObtenuSem2;
        $data['pourcentage_global'] = $totalMaxGeneral > 0 ? ($data['grand_total_obtenu'] / $totalMaxGeneral) * 100 : 0;
        $data['mention'] = $this->calculerMention($data['pourcentage_global'], $configs);
        $data['rang'] = $this->calculerRangEleve($eleve_id, $data['eleve']['classe_id'], $annee_id);

        require_once ROOT . '/views/bulletin/bulletin.php';
    }

    private function calculerMention($pct, $configs) {
        if ($pct >= 80) return "Excellent";
        if ($pct >= 70) return "Très Bien";
        if ($pct >= 60) return "Bien";
        if ($pct >= 50) return "Passable";
        return "Insuffisant";
    }

    private function calculerRangEleve($eleve_id, $classe_id, $annee_id) {
        $noteModel = new Note();
        $classements = $noteModel->getSommePointsClasse($classe_id, $annee_id);
        usort($classements, fn($a, $b) => $b['total_points'] <=> $a['total_points']);
        foreach ($classements as $i => $item) {
            if ($item['eleve_id'] == $eleve_id) return ($i + 1) . 'e / ' . count($classements);
        }
        return '-';
    }
}<?php
/**
 * BulletinController - Corrigé pour bulletin officiel RDC
 * Problème résolu : les notes n'apparaissaient pas car le contrôleur passait $fiches
 * au lieu de $notes, et les clés de données ne correspondaient pas.
 */
class BulletinController {
    public function __construct() {
        App::authCheck();
    }

    public function voir($eleve_id, $annee_id) {
        $eleve_id = (int)$eleve_id;
        $annee_id = (int)$annee_id;

        $eleveModel = new Eleve();
        $noteModel  = new Note();
        $configModel = new Config();
        $db = Database::getInstance();

        /* ========================= 1. RÉCUPÉRATION ÉLÈVE ========================= */
        $eleve = $eleveModel->getProfileWithClasse($eleve_id);
        if (!$eleve) die("Élève introuvable.");

        // Mapping des champs BDD → champs attendus par le bulletin
        // La BDD a 'ecole', le bulletin attend 'nom_ecole'
        $eleve['nom_ecole'] = $eleve['nom_ecole'] ?? $eleve['ecole'] ?? '...';
        
        // Si getProfileWithClasse ne retourne pas nom_classe / nom_promotion,
        // on les récupère manuellement
        if (empty($eleve['nom_classe']) || empty($eleve['nom_promotion'])) {
            $stmt = $db->prepare(
                "SELECT c.nom_classe, p.nom_promotion 
                 FROM eleves e
                 JOIN classes c ON c.id = e.classe_id
                 JOIN promotions p ON p.id = c.promotion_id
                 WHERE e.id = :eid"
            );
            $stmt->execute([':eid' => $eleve_id]);
            $classeInfo = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($classeInfo) {
                $eleve['nom_classe']    = $eleve['nom_classe']    ?? $classeInfo['nom_classe']    ?? '';
                $eleve['nom_promotion'] = $eleve['nom_promotion'] ?? $classeInfo['nom_promotion'] ?? '';
            }
        }

        // Si toujours vide, utiliser des valeurs par défaut pour éviter les "..."
        $eleve['nom_classe']    = $eleve['nom_classe']    ?? '';
        $eleve['nom_promotion'] = $eleve['nom_promotion'] ?? '';

        /* ========================= 2. RÉCUPÉRATION NOTES ========================= */
        // Note.php retourne déjà les bonnes clés :
        // nom_branche, max_tj_semestre, max_ex_semestre, p1, p2, p3, p4, ex_sem1, ex_sem2, rep_pourcentage, rep_signature
        $notes = $noteModel->getNotesByEleveAndAnnee($eleve_id, $annee_id);

        // Si les notes sont NULL (pas encore saisies), on les remplace par 0
        foreach ($notes as &$n) {
            $n['p1'] = $n['p1'] ?? 0;
            $n['p2'] = $n['p2'] ?? 0;
            $n['p3'] = $n['p3'] ?? 0;
            $n['p4'] = $n['p4'] ?? 0;
            $n['ex_sem1'] = $n['ex_sem1'] ?? 0;
            $n['ex_sem2'] = $n['ex_sem2'] ?? 0;
            $n['max_tj_semestre'] = $n['max_tj_semestre'] ?? 0;
            $n['max_ex_semestre'] = $n['max_ex_semestre'] ?? 0;
            $n['rep_pourcentage'] = $n['rep_pourcentage'] ?? '';
            $n['rep_signature']   = $n['rep_signature']   ?? '';
        }
        unset($n); // éviter les effets de bord avec la référence

        /* ========================= 3. RANG ET EFFECTIF ========================= */
        $classements = $noteModel->getSommePointsClasse($eleve_id, $annee_id);
        // getSommePointsClasse attend classe_id, pas eleve_id — corrigé ci-dessous
        // On récupère le classement complet de la classe
        $classements = $noteModel->getSommePointsClasse($eleve['classe_id'] ?? 0, $annee_id);
        
        $rang = '';
        $effectif = count($classements);
        
        if (!empty($classements)) {
            usort($classements, fn($a, $b) => $b['total_points'] <=> $a['total_points']);
            foreach ($classements as $i => $item) {
                if ($item['eleve_id'] == $eleve_id) {
                    $rang = (string)($i + 1);
                    break;
                }
            }
        }
        
        $eleve['rang'] = $rang;
        $eleve['effectif'] = (string)$effectif;

        /* ========================= 4. ANNÉE SCOLAIRE ========================= */
        // Récupération de l'année scolaire si pas dans le profil
        if (empty($eleve['annee_scolaire'])) {
            $stmt = $db->prepare("SELECT annee FROM annees_scolaires WHERE id = :aid");
            $stmt->execute([':aid' => $annee_id]);
            $as = $stmt->fetch(PDO::FETCH_ASSOC);
            $eleve['annee_scolaire'] = $as['annee'] ?? '2024 - 2025';
        }

        /* ========================= 5. PRÉPARATION DATA POUR LA VUE ========================= */
        // Le bulletin officiel attend :
        //  - $eleve   (array)
        //  - $notes   (array) avec les clés : nom_branche, max_tj_semestre, max_ex_semestre,
        //             p1, p2, p3, p4, ex_sem1, ex_sem2, rep_pourcentage, rep_signature
        //  - $configs (optionnel pour les mentions)
        
        $data = [];
        $data['eleve'] = $eleve;
        $data['notes'] = $notes;          // ← AVANT : $data['fiches'] = $fichesBulletins
        
        // Les calculs de totaux, pourcentage, mention sont faits DANS le bulletin officiel
        // mais vous pouvez les garder ici si d'autres vues en ont besoin
        $configs = $configModel->getAll();
        $data['configs'] = $configs;
        $data['mention'] = $this->calculerMention($data['pourcentage_global'] ?? 0, $configs);

        // Extraction dans la portée locale (si votre framework fait un extract)
        // ou bien les vues y accèdent directement via $data['eleve'], $data['notes']
        // Si votre framework fait extract($data), alors $eleve et $notes seront disponibles
        extract($data);
        
        require_once ROOT . '/views/admin/bulletin.php';
    }

    private function calculerMention($pct, $configs) {
        if ($pct >= 80) return "Excellent";
        if ($pct >= 70) return "Très Bien";
        if ($pct >= 60) return "Bien";
        if ($pct >= 50) return "Passable";
        return "Insuffisant";
    }
}
