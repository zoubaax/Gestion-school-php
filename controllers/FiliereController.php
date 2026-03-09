<?php
require_once __DIR__ . '/../models/FiliereModel.php';

/**
 * FiliereController - Handles filiere CRUD operations
 */
class FiliereController {
    private FiliereModel $filiereModel;
    
    public function __construct() {
        $this->checkAdminAuth();
        $this->filiereModel = new FiliereModel();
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
     * List all filieres
     */
    public function index(): void {
        $filieres = $this->filiereModel->getAllWithCount();
        require __DIR__ . '/../views/admin/filieres/liste.php';
    }
    
    /**
     * Create new filiere (show form or process)
     */
    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processCreate();
        } else {
            require __DIR__ . '/../views/admin/filieres/ajouter.php';
        }
    }
    
    /**
     * Process filiere creation
     */
    private function processCreate(): void {
        $data = [
            'codef' => $_POST['codef'],
            'intitulef' => $_POST['intitulef'],
            'responsable' => $_POST['responsable'] ?? '',
            'nbplaces' => $_POST['nbplaces'] ?? null
        ];
        
        if ($this->filiereModel->create($data)) {
            $_SESSION['success'] = "Filière ajoutée avec succès";
            header('Location: index.php?page=filieres');
        } else {
            $_SESSION['erreur'] = "Erreur lors de l'ajout";
            header('Location: index.php?page=filieres&action=ajouter');
        }
        exit();
    }
    
    /**
     * Edit filiere (show form or process)
     */
    public function edit(): void {
        $code = $_GET['code'] ?? '';
        
        if (!$code) {
            header('Location: index.php?page=filieres');
            exit();
        }
        
        $filiere = $this->filiereModel->getByCode($code);
        
        if (!$filiere) {
            header('Location: index.php?page=filieres');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processEdit($code);
        } else {
            require __DIR__ . '/../views/admin/filieres/modifier.php';
        }
    }
    
    /**
     * Process filiere update
     */
    private function processEdit(string $code): void {
        $data = [
            'intitulef' => $_POST['intitulef'],
            'responsable' => $_POST['responsable'] ?? '',
            'nbplaces' => $_POST['nbplaces'] ?? null
        ];
        
        if ($this->filiereModel->update($code, $data)) {
            $_SESSION['success'] = "Filière modifiée avec succès";
            header('Location: index.php?page=filieres');
        } else {
            $_SESSION['erreur'] = "Erreur lors de la modification";
            header('Location: index.php?page=filieres&action=modifier&code=' . $code);
        }
        exit();
    }
    
    /**
     * Delete filiere
     */
    public function delete(): void {
        $code = $_GET['code'] ?? '';
        
        if ($code) {
            $this->filiereModel->delete($code);
        }
        
        header('Location: index.php?page=filieres');
        exit();
    }
}
