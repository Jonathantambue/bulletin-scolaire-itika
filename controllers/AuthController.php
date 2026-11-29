<?php
/**
 * Contrôleur d'Authentification - Gestion des accès de l'ITIKA
 */

class AuthController {

    /**
     * Gère l'affichage du formulaire et le traitement de la connexion
     */
    public function login() {
        // Sécurité : Démarrer la session si elle ne l'est pas encore
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Si l'utilisateur est déjà connecté, on le redirige directement vers son espace
        if (isset($_SESSION['user_id']) && isset($_SESSION['user_role'])) {
            $this->redirectByRole($_SESSION['user_role']);
            return;
        }

        // Si le formulaire est soumis (Méthode POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // OPTIMISATION : On utilise les données brutes sans App::clean() pour éviter les conflits d'encodage
            $username = isset($_POST['username']) ? trim($_POST['username']) : '';
            $password = isset($_POST['password']) ? trim($_POST['password']) : ''; 

            if (empty($username) || empty($password)) {
                App::setFlash('danger', 'Veuillez remplir tous les champs.');
                $this->renderLogin();
                return;
            }

            // Détermination sécurisée du chemin racine si ROOT n'est pas défini globalement
            $rootPath = defined('ROOT') ? ROOT : dirname(__DIR__);

            // Chargement sécurisé du modèle Utilisateur
            if (file_exists($rootPath . '/models/Utilisateur.php')) {
                require_once $rootPath . '/models/Utilisateur.php';
            }
            
            if (class_exists('Utilisateur')) {
                // Instanciation du modèle Utilisateur pour vérifier les Admins et Préfets
                $userModel = new Utilisateur();
                $user = $userModel->findByUsername($username);

                if ($user) {
                    // DOUBLE SÉCURITÉ ANTI-BUG : Vérifie d'abord en Bcrypt standard, et sinon en MD5 / Texte clair
                    $isBcryptValid = password_verify($password, $user['password']);
                    $isMd5Valid    = (md5($password) === $user['password'] || $password === $user['password']);

                    if ($isBcryptValid || $isMd5Valid) {
                        // Initialisation de la session pour l'Admin ou le Préfet
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['user_nom'] = $user['nom_complet'];
                        $_SESSION['user_role'] = $user['role']; // 'admin' ou 'prefet'

                        App::setFlash('success', 'Connexion réussie ! Bienvenue ' . $user['nom_complet']);
                        $this->redirectByRole($user['role']);
                        return;
                    }
                } 
            }

            // Si ce n'est ni un admin ni un préfet, on vérifie si c'est un élève (Connexion par Matricule)
            if (file_exists($rootPath . '/models/Eleve.php')) {
                require_once $rootPath . '/models/Eleve.php';
            }

            if (class_exists('Eleve')) {
                $eleveModel = new Eleve();
                $eleve = $eleveModel->findByMatricule($username);

                if ($eleve) {
                    $isBcryptValidEleve = password_verify($password, $eleve['password']);
                    $isMd5ValidEleve    = (md5($password) === $eleve['password'] || $password === $eleve['password']);

                    if ($isBcryptValidEleve || $isMd5ValidEleve) {
                        // Initialisation de la session pour l'Élève
                        $_SESSION['user_id'] = $eleve['id'];
                        $_SESSION['username'] = $eleve['matricule'];
                        $_SESSION['user_nom'] = $eleve['nom'] . ' ' . $eleve['postnom'];
                        $_SESSION['user_role'] = 'eleve';

                        App::setFlash('success', 'Connexion réussie ! Bienvenue dans ton espace.');
                        App::redirect('eleve/mon_espace');
                        return;
                    }
                }
            }

            // Si aucun compte ne correspond après les vérifications de sécurité
            App::setFlash('danger', 'Identifiants ou mot de passe incorrects.');
            $this->renderLogin();
            return;

        } else {
            // Si c'est un accès normal par l'URL, on affiche juste la page
            $this->renderLogin();
        }
    }

    /**
     * Gère la déconnexion complète et détruit la session proprement
     */
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // On vide le tableau de session
        $_SESSION = [];
        
        // Destruction du cookie de session dans le navigateur
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // On détruit la session sur le serveur
        session_destroy();
        
        // On réouvre une session propre UNIQUEMENT pour faire passer le message flash de succès
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        App::setFlash('success', 'Vous avez été déconnecté avec succès.');
        App::redirect('auth/login');
    }

    /**
     * Fonction interne pour charger la vue de connexion
     */
    private function renderLogin() {
        $rootPath = defined('ROOT') ? ROOT : dirname(__DIR__);

        if (file_exists($rootPath . '/views/auth/login.php')) {
            require_once $rootPath . '/views/auth/login.php';
        } else {
            die("Erreur critique : La vue '/views/auth/login.php' est manquante au chemin : " . $rootPath . '/views/auth/login.php');
        }
    }

    /**
     * Oriente l'utilisateur selon son rôle après connexion
     */
    private function redirectByRole($role) {
        if ($role === 'admin') {
            App::redirect('admin/dashboard');
        } elseif ($role === 'prefet') {
            App::redirect('prefet/selection');
        } else {
            App::redirect('eleve/mon_espace');
        }
    }
}