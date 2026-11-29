<?php
/**
 * Contrôleur de Statistiques - Analyse des rendements scolaires de l'ITIKA
 */

class StatController {

    /**
     * Sécurise l'accès : Seuls les admins et préfets ont accès aux statistiques globales
     */
    public function __construct() {
        App::authCheck();
        if ($_SESSION['user_role'] !== 'admin' && $_SESSION['user_role'] !== 'prefet') {
            http_response_code(403);
            die("<h1>Accès refusé aux données statistiques de l'établissement.</h1>");
        }
    }

    /**
     * API AJAX : Fournit les taux de réussite et d'échec globaux pour le graphique du Dashboard
     * @param int $annee_id
     */
    public function getTauxReussiteEchecAjax($annee_id) {
        header('Content-Type: application/json');
        $annee_id = (int)$annee_id;

        $noteModel = new Note();
        // Récupérer la liste des totaux de tous les élèves pour l'année sélectionnée
        $tousLesPoints = $noteModel->getAllElevesTotalsByAnnee($annee_id);

        $reussite = 0;
        $echec = 0;
        $totalEleves = count($tousLesPoints);

        foreach ($tousLesPoints as $elevePoints) {
            $maxGeneral = (float)$elevePoints['max_general'];
            $pointsObtenus = (float)$elevePoints['total_obtenu'];

            if ($maxGeneral > 0) {
                $pourcentage = ($pointsObtenus / $maxGeneral) * 100;
                if ($pourcentage >= 50.0) {
                    $reussite++;
                } else {
                    $echec++;
                }
            }
        }

        // Calcul des pourcentages pour le graphique en camembert (Pie Chart)
        $tauxReussite = $totalEleves > 0 ? round(($reussite / $totalEleves) * 100, 1) : 0;
        $tauxEchec = $totalEleves > 0 ? round(($echec / $totalEleves) * 100, 1) : 0;

        echo json_encode([
            'reussite' => $tauxReussite,
            'echec' => $tauxEchec,
            'total_eleves' => $totalEleves
        ]);
        exit();
    }

    /**
     * API AJAX : Fournit la moyenne générale obtenue par chaque Option (Graphique en barres)
     * @param int $annee_id
     */
    public function getMoyenneParOptionAjax($annee_id) {
        header('Content-Type: application/json');
        $annee_id = (int)$annee_id;

        $db = Database::getInstance();
        // Requête analytique pour grouper les moyennes par option d'étude
        $stmt = $db->prepare("
            SELECT o.nom_option, 
                   AVG(n.tj_sem1 + n.ex_sem1 + n.tj_sem2 + n.ex_sem2) as moyenne_points
            FROM notes n
            JOIN eleves e ON n.eleve_id = e.id
            JOIN classes c ON e.classe_id = c.id
            JOIN options_etudes o ON c.option_id = o.id
            WHERE n.annee_scolaire_id = ?
            GROUP BY o.id
        ");
        $stmt->execute([$annee_id]);
        $stats = $stmt->fetchAll();

        echo json_encode($stats);
        exit();
    }
}