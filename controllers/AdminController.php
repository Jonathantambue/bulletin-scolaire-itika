<?php

class AdminController {

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . 'auth/login');
            exit;
        }
    }

    // --- DASHBOARD ---
    public function dashboard() {
        $this->render('admin/dashboard', [
            'total_eleves'     => $this->safeCall('Eleve', 'countAll'),
            'total_promotions' => $this->safeCall('Classe', 'countPromotions'),
            'total_classes'    => $this->safeCall('Classe', 'countClasses'),
            'total_options'    => $this->safeCall('Classe', 'countOptions'),
            'annee_active'     => $this->safeCall('Config', 'getAnneeActive', 'Non définie'),
            'total_bulletins'  => $this->safeCall('Note', 'countBulletins')
        ]);
    }

    // --- GESTION DES NOTES ---
    public function saisir_notes($classe_id = null, $eleve_id = null) {
        $annee_raw = $this->safeCall('Config', 'getActiveAnneeId', 1);
        $annee_id = (is_array($annee_raw)) ? (int)($annee_raw[0] ?? 1) : (int)$annee_raw;
        
        if (!$classe_id) {
            $this->render('admin/choisir_classe', ['classes' => $this->safeCall('Classe', 'getAllClassesWithDetails', [])]);
            return;
        }
        
        $eleveModel = new Eleve();
        if (!$eleve_id) {
            $this->render('admin/liste_eleves', [
                'eleves' => $eleveModel->getByClasseAndAnnee((int)$classe_id, $annee_id), 
                'classe_id' => $classe_id
            ]);
            return;
        }
        
        $noteModel = new Note();
        $this->render('admin/saisie_notes', [
            'eleve' => $eleveModel->getProfileWithClasse($eleve_id),
            'notes' => $noteModel->getNotesByEleveAndAnnee($eleve_id, $annee_id),
            'classe_id' => $classe_id
        ]);
    }

    // --- GESTION INSCRIPTION (CORRIGÉ) ---
    public function traitement_inscription() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            App::redirect('admin/inscrire_eleve');
            return;
        }

        $eleveModel = new Eleve();
        $data = [
            'matricule' => $_POST['matricule'] ?? 'N/A',
            'password'  => $_POST['password'] ?? '123456',
            'nom'       => $_POST['nom'] ?? '',
            'postnom'   => $_POST['postnom'] ?? '',
            'prenom'    => $_POST['prenom'] ?? '',
            'sexe'      => $_POST['sexe'] ?? 'M',
            'classe_id' => (int)($_POST['classe_id'] ?? 0),
            'annee_id'  => (int)($_POST['annee_id'] ?? 0) // Clé harmonisée pour correspondre à ton modèle
        ];

        if ($eleveModel->create($data)) {
            App::setFlash('success', 'Élève inscrit avec succès.');
            App::redirect('admin/saisir_notes/' . $data['classe_id']);
        } else {
            App::setFlash('danger', 'Erreur lors de l\'inscription.');
            App::redirect('admin/inscrire_eleve');
        }
    }

    // --- BULLETIN (STABILISÉ) ---
    public function bulletin($eleve_id) {
        $annee_raw = $this->safeCall('Config', 'getActiveAnneeId', 1);
        $annee_id = (is_array($annee_raw)) ? (int)($annee_raw[0] ?? 1) : (int)$annee_raw;
        
        $eleveModel = new Eleve();
        $noteModel = new Note();
        
        // On utilise la méthode qui existe réellement dans Note.php
        $notes = $noteModel->getNotesByEleveAndAnnee($eleve_id, $annee_id);
        
        $this->render('admin/bulletin', [
            'eleve' => $eleveModel->getProfileWithClasse($eleve_id),
            'bulletin_data' => [
                'details' => $notes,
                // On laisse le calcul à la vue ou on le fait ici si nécessaire
                'max_general' => 0, 
                'total_general' => 0
            ]
        ]);
    }

    // --- ENREGISTREMENT NOTES ---
    public function enregistrerNotes() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { App::redirect('admin/saisir_notes'); return; }
        
        $eleve_id = (int)$_POST['eleve_id'];
        $annee_id = (int)$_POST['annee_id'];
        $notes_data = $_POST['notes'] ?? []; 

        $noteModel = new Note();
        
        if ($noteModel->saveNotesBatch($eleve_id, $annee_id, $notes_data)) {
            App::setFlash('success', 'Notes enregistrées avec succès.');
        } else {
            App::setFlash('danger', 'Erreur lors de l\'enregistrement.');
        }
        
        App::redirect('admin/saisir_notes/' . $_POST['classe_id'] ?? '');
    }

    // --- STRUCTURES ---
    public function structures() {
        $classeModel = class_exists('Classe') ? new Classe() : null;
        $this->render('admin/structures', [
            'classes' => ($classeModel && method_exists($classeModel, 'getAllClassesWithDetails')) ? $classeModel->getAllClassesWithDetails() : [],
            'annees'  => $this->safeCall('AnneeScolaire', 'getAll', []),
            'options' => $this->safeCall('OptionEtude', 'getAll', [])
        ]);
    }

    // --- MÉTHODES UTILES ---
    public function ajouter($type) { $this->render('admin/ajouter', ['type' => $type]); }

    public function traitement_ajout() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') App::redirect('admin/structures');
        $type = $_POST['type'] ?? '';
        $nom  = trim($_POST['nom'] ?? '');
        if (empty($nom)) { App::setFlash('danger', 'Le nom est obligatoire.'); App::redirect('admin/structures'); }
        
        if ($type === 'classe') (new Classe())->create(['nom_classe' => $nom, 'option_id' => $_POST['option_id'] ?? 1]);
        elseif ($type === 'annee') (new AnneeScolaire())->create(['libelle' => $nom]);
        elseif ($type === 'option') (new OptionEtude())->create(['nom_option' => $nom]);
        
        App::setFlash('success', 'Ajout effectué avec succès.');
        App::redirect('admin/structures');
    }

    public function traitement_ajout_branche() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') App::redirect('admin/structures');
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO branches (nom_branche, max_tj_semestre, max_ex_semestre, classe_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_POST['nom_branche'], (int)$_POST['max_tj_semestre'], (int)$_POST['max_ex_semestre'], (int)$_POST['classe_id']]);
        App::setFlash('success', 'Matière ajoutée avec succès.');
        App::redirect('admin/structures');
    }

    public function inscrire_eleve() {
        $this->render('admin/inscrire_eleve', [
            'classes' => $this->safeCall('Classe', 'getAllClassesWithDetails', []),
            'annees'  => $this->safeCall('AnneeScolaire', 'getAll', [])
        ]);
    }

    public function sauvegarder() {
        $filename = 'backup_itika_' . date('Y-m-d_H-i-s') . '.sql';
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $db = Database::getInstance();
        $tables = ['annees_scolaires', 'classes', 'eleves', 'notes', 'options_etudes', 'promotions'];
        foreach ($tables as $table) {
            $stmt = $db->query("SELECT * FROM $table");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $cols = implode('`, `', array_keys($row));
                $vals = array_map(function($v) use ($db) { return $db->quote($v); }, array_values($row));
                echo "INSERT INTO `$table` (`$cols`) VALUES (" . implode(', ', $vals) . ");\n";
            }
        }
        exit;
    }

    public function parametres() {
        $this->render('admin/parametres', [
            'annee_active' => $this->safeCall('Config', 'getAnneeActive', 'Non définie'),
            'all_annees'   => $this->safeCall('AnneeScolaire', 'getAll', [])
        ]);
    }

    private function safeCall($modelName, $method, $default = []) {
        if (class_exists($modelName)) {
            $instance = new $modelName();
            if (method_exists($instance, $method)) return $instance->$method();
        }
        return $default;
    }

    private function render(string $view, array $data = []) {
        extract($data);
        $viewPath = ROOT . '/views/' . $view . '.php';
        if (file_exists($viewPath)) {
            require ROOT . '/views/layout/header.php';
            require ROOT . '/views/layout/sidebar.php';
            require $viewPath;
            require ROOT . '/views/layout/footer.php';
        } else {
            die("Erreur : Vue introuvable -> $viewPath");
        }
    }
}