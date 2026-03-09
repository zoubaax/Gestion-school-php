<?php
require_once __DIR__ . '/../models/EtudiantModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/DocumentModel.php';

/**
 * UserController - Handles student user area
 */
class UserController {
    private EtudiantModel $etudiantModel;
    private UserModel $userModel;
    private DocumentModel $documentModel;
    
    public function __construct() {
        $this->checkUserAuth();
        $this->etudiantModel = new EtudiantModel();
        $this->userModel = new UserModel();
        $this->documentModel = new DocumentModel();
    }
    
    /**
     * Check if user is logged in
     */
    private function checkUserAuth(): void {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login&erreur=acces');
            exit();
        }
    }
    
    /**
     * Display user profile
     */
    public function profile(): void {
        $etudiant = $this->etudiantModel->getByCode($_SESSION['etudiant_id']);
        
        if (!$etudiant) {
            header('Location: index.php?page=logout');
            exit();
        }
        
        require __DIR__ . '/../views/user/profil.php';
    }
    
    /**
     * Display user grades
     */
    public function notes(): void {
        $etudiant = $this->etudiantModel->getByCode($_SESSION['etudiant_id']);
        
        if (!$etudiant) {
            header('Location: index.php?page=logout');
            exit();
        }
        
        require __DIR__ . '/../views/user/notes.php';
    }
    
    /**
     * Display and handle documents
     */
    public function documents(): void {
        $etudiant = $this->etudiantModel->getByCode($_SESSION['etudiant_id']);
        
        if (!$etudiant) {
            header('Location: index.php?page=logout');
            exit();
        }
        
        $documents = $this->documentModel->getByEtudiant($_SESSION['etudiant_id']);
        
        require __DIR__ . '/../views/user/documents.php';
    }
    
    /**
     * Change password (show form or process)
     */
    public function changePassword(): void {
        $erreur = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ancien = $_POST['ancien_password'] ?? '';
            $nouveau = $_POST['nouveau_password'] ?? '';
            $confirmation = $_POST['confirmation_password'] ?? '';
            
            // Verify old password
            $user = $this->userModel->getById($_SESSION['user_id']);
            
            if (!password_verify($ancien, $user['password'])) {
                $erreur = "Ancien mot de passe incorrect";
            } elseif (strlen($nouveau) < 6) {
                $erreur = "Le nouveau mot de passe doit contenir au moins 6 caractères";
            } elseif ($nouveau !== $confirmation) {
                $erreur = "Les mots de passe ne correspondent pas";
            } else {
                if ($this->userModel->updatePassword($_SESSION['user_id'], $nouveau)) {
                    $success = "Mot de passe modifié avec succès";
                } else {
                    $erreur = "Erreur lors de la modification";
                }
            }
        }
        
        require __DIR__ . '/../views/user/changer_password.php';
    }
}
