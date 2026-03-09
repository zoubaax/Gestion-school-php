<?php
require_once __DIR__ . '/../models/EtudiantModel.php';
require_once __DIR__ . '/../models/FiliereModel.php';
require_once __DIR__ . '/../models/DocumentModel.php';

/**
 * AdminController - Handles admin dashboard
 */
class AdminController {
    private EtudiantModel $etudiantModel;
    private FiliereModel $filiereModel;
    private DocumentModel $documentModel;
    
    public function __construct() {
        $this->checkAdminAuth();
        $this->etudiantModel = new EtudiantModel();
        $this->filiereModel = new FiliereModel();
        $this->documentModel = new DocumentModel();
    }
    
    /**
     * Check if user is admin
     */
    private function checkAdminAuth(): void {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header('Location: index.php?page=login&erreur=acces');
            exit();
        }
    }
    
    /**
     * Display admin dashboard
     */
    public function dashboard(): void {
        $stats = $this->etudiantModel->getStats();
        $stats['total_filieres'] = $this->filiereModel->getCount();
        $stats['total_documents'] = $this->documentModel->getCount();
        
        $meilleur = $this->etudiantModel->getBestStudent();
        
        require __DIR__ . '/../views/admin/dashboard.php';
    }
}
