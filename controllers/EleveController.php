<?php
/**
 * Contrôleur Élève - Gestion de l'espace personnel
 * Version Finale : Stable et extensible
 */

class EleveController {

    public function __construct() {
        App::authCheck();
        
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'eleve') {
            http_response_code(403);
            die("<h1>Accès refusé.</h1>");
        }
    }

    /**
     * Page d'accueil : Profil et Paramètres
     */
    public function mon_espace() {
        $eleveModel = new Eleve();
        $eleveId = $_SESSION['user_id'];

        $data['eleve'] = $eleveModel->getProfileWithClasse($eleveId);

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
            $this->handlePasswordChange($eleveModel, $eleveId);
        }

        $this->render('eleve/mon_espace', $data);
    }

    /**
     * Nouvelle fonctionnalité : Bulletin de notes
     */
    public function mon_bulletin() {
        $eleveId = $_SESSION['user_id'];
        
        // Utilisation de modèles isolés
        $eleveModel = new Eleve();
        $noteModel  = new Note();
        
        // Récupération de l'année active (via le modèle Config ou helper)
        $anneeId = $this->getActiveAnnee();

        

        $data = [
            'eleve' => $eleveModel->getProfileWithClasse($eleveId),
            'notes' => $noteModel->getNotesByEleveAndAnnee($eleveId, $anneeId)
        ];
        

        $this->render('eleve/bulletin', $data);
       
    }

    // --- LOGIQUE PRIVÉE (Isolation) ---

    private function handlePasswordChange(Eleve $model, $id) {
        $old = $_POST['old_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $conf = $_POST['confirm_password'] ?? '';

        if (empty($old) || empty($new) || empty($conf)) {
            App::setFlash('danger', 'Tous les champs sont obligatoires.');
            return;
        }

        if ($new !== $conf) {
            App::setFlash('danger', 'La confirmation ne correspond pas.');
            return;
        }

        $current = $model->find($id);
        if ($current && password_verify($old, $current['password'])) {
            $model->updatePassword($id, password_hash($new, PASSWORD_DEFAULT));
            App::setFlash('success', 'Mot de passe mis à jour.');
            App::redirect('eleve/mon_espace');
        } else {
            App::setFlash('danger', 'Ancien mot de passe incorrect.');
        }
    }

  private function getActiveAnnee()
{
    if (class_exists('Config')) {
        $config = new Config();
        return $config->getActiveAnneeId();
    }

    return 1;
}

    private function render($view, $data = []) {
        extract($data);
        $viewPath = ROOT . '/views/' . $view . '.php';
        if (file_exists($viewPath)) {
            require ROOT . '/views/layout/header.php';
            require ROOT . '/views/layout/sidebar.php';
            require $viewPath;
            require ROOT . '/views/layout/footer.php';
        } else {
            die("Erreur : Vue <code>$view</code> introuvable.");
        }
    }
}