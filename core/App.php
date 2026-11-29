<?php
/**
 * Classe utilitaire - Gestion de la sécurité et des sessions
 */

class App {

    public static function clean($data) {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    public static function redirect($path) {
        // Correction : On utilise une base fixe pour éviter les erreurs de chemin
        $url = '/bulletin/' . ltrim($path, '/');
        header("Location: $url");
        exit();
    }

    public static function authCheck() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            self::redirect('auth/login');
        }
    }

    /**
     * Version optimisée : Permet à l'admin d'accéder à tout
     */
    public static function roleCheck($role) {
        self::authCheck();
        
        // Si l'utilisateur est un admin, on autorise tout
        if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
            return true;
        }

        // Sinon, on vérifie si le rôle correspond
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== $role) {
            http_response_code(403);
            die("<h1>Accès refusé</h1><p>Vous n'avez pas les autorisations nécessaires.</p>");
        }
    }

    public static function setFlash($type, $message) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    public static function displayFlash() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (isset($_SESSION['flash'])) {
            echo '<div class="alert alert-' . $_SESSION['flash']['type'] . ' alert-dismissible fade show" role="alert">' . 
                 $_SESSION['flash']['message'] . 
                 '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
            unset($_SESSION['flash']);
        }
    }
}