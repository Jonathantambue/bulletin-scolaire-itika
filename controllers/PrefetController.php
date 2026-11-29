<?php
/**
 * Contrôleur Préfet des Études - Gestion de l'encodage des points
 */

class PrefetController {

    /**
     * Constructeur - Sécurise l'accès pour le rôle préfet
     */
    public function __construct() {
        // Bloque l'accès si l'utilisateur n'est pas le préfet ou l'administrateur
        App::authCheck();
        if ($_SESSION['user_role'] !== 'prefet' && $_SESSION['user_role'] !== 'admin') {
            http_response_code(403);
            die("<h1>Accès réservé au corps professoral et administratif.</h1>");
        }
    }

    /**
     * Page de sélection initiale des classes
     */
    public function selection() {
        $classeModel = new Classe();
        $configModel = new Config();

        $data['annees'] = $classeModel->getAllAnnees();
        $data['promotions'] = $classeModel->getAllPromotions();
        $data['annee_active'] = $configModel->getAnneeActive();

        // Chargement des vues de filtrage
        require_once ROOT . '/views/layout/header.php';
        require_once ROOT . '/views/layout/sidebar.php';
        require_once ROOT . '/views/prefet/selection.php';
        require_once ROOT . '/views/layout/footer.php';
    }

    /**
     * API AJAX : Retourne les options liées à une promotion donnée (Appelé par main.js)
     */
    public function getOptionsByPromotion($promotion_id) {
        header('Content-Type: application/json');
        
        $db = Database::getInstance();
        // Récupérer les options associées à cette promotion via la table des classes
        $stmt = $db->prepare("
            SELECT DISTINCT o.id, o.nom_option 
            FROM options_etudes o
            JOIN classes c ON c.option_id = o.id
            WHERE c.promotion_id = ?
        ");
        $stmt->execute([$promotion_id]);
        $options = $stmt->fetchAll();

        echo json_encode($options);
        exit();
    }

    /**
     * Page principale de la grille d'encodage des notes pour les élèves d'une classe
     */
    public function encodage() {
        // Récupération des paramètres de filtrage depuis l'URL ou le formulaire
        $classe_id = isset($_GET['classe']) ? (int)$_GET['classe'] : 0;
        $annee_id = isset($_GET['annee']) ? (int)$_GET['annee'] : 0;

        if ($classe_id === 0 || $annee_id === 0) {
            App::setFlash('warning', 'Veuillez sélectionner les critères valides.');
            App::redirect('prefet/selection');
        }

        $eleveModel = new Eleve();
        $brancheModel = new Branche();
        $noteModel = new Note();

        // Récupérer tous les élèves inscrits dans cette classe pour cette année
        $data['eleves'] = $eleveModel->getByClasseAndAnnee($classe_id, $annee_id);
        // Récupérer la liste complète des branches pour le tableau
        $data['branches'] = $brancheModel->getAll();
        
        $data['classe_id'] = $classe_id;
        $data['annee_id'] = $annee_id;

        require_once ROOT . '/views/layout/header.php';
        require_once ROOT . '/views/layout/sidebar.php';
        require_once ROOT . '/views/prefet/encodage.php';
        require_once ROOT . '/views/layout/footer.php';
    }

    /**
     * API AJAX : Traite l'enregistrement dynamique d'une note en direct (Appelé au 'blur' par main.js)
     */
    public function saveNoteAjax() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $note_id = (int)$_POST['note_id'];
            $champ = App::clean($_POST['champ']); // ex: tj_sem1, ex_sem1, tj_sem2, ex_sem2
            $valeur = $_POST['valeur'] === "" ? null : (float)$_POST['valeur'];

            // Liste des champs autorisés pour éviter les injections de colonnes malveillantes
            $champsAutorises = ['tj_sem1', 'ex_sem1', 'tj_sem2', 'ex_sem2', 'repechage'];

            if (!in_array($champ, $champsAutorises)) {
                echo json_encode(['success' => false, 'message' => 'Champ invalide']);
                exit();
            }

            $noteModel = new Note();
            $success = $noteModel->updateSingleField($note_id, $champ, $valeur);

            echo json_encode(['success' => $success]);
            exit();
        }

        echo json_encode(['success' => false, 'message' => 'Requête non autorisée']);
        exit();
    }
}