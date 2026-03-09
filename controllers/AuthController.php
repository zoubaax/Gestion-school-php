<?php
require_once __DIR__ . '/../models/UserModel.php';

/**
 * AuthController - Handles authentication (login/logout)
 */
class AuthController {
    private UserModel $userModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
    }
    
    /**
     * Display login form
     */
    public function login(): void {
        // Redirect if already logged in
        if (isset($_SESSION['user_id'])) {
            if ($_SESSION['role'] == 'admin') {
                header('Location: index.php?page=dashboard');
            } else {
                header('Location: index.php?page=profil');
            }
            exit();
        }
        
        $last_login = $_COOKIE['last_login'] ?? '';
        $erreur = $_GET['erreur'] ?? '';
        
        require __DIR__ . '/../views/auth/login.php';
    }
    
    /**
     * Process authentication
     */
    public function authenticate(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=login');
            exit();
        }
        
        $login = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($login) || empty($password)) {
            header('Location: index.php?page=login&erreur=1');
            exit();
        }
        
        $user = $this->userModel->authenticate($login, $password);
        
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['login'] = $user['login'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['etudiant_id'] = $user['etudiant_id'];
            $_SESSION['heure_connexion'] = date('Y-m-d H:i:s');
            
            // Update last connection
            $this->userModel->updateLastConnection($user['id']);
            
            // Set cookie for last login
            setcookie('last_login', $login, time() + (30 * 24 * 3600), '/');
            
            if ($user['role'] == 'admin') {
                header('Location: index.php?page=dashboard');
            } else {
                header('Location: index.php?page=profil');
            }
            exit();
        } else {
            header('Location: index.php?page=login&erreur=1');
            exit();
        }
    }
    
    /**
     * Logout user
     */
    public function logout(): void {
        session_destroy();
        header('Location: index.php?page=login');
        exit();
    }
}
