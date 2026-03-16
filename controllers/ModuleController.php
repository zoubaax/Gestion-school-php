<?php
require_once __DIR__ . '/../models/ModuleModel.php';
require_once __DIR__ . '/../models/FiliereModel.php';

/**
 * ModuleController - Handles academic modules CRUD operations
 */
class ModuleController {
    private ModuleModel $moduleModel;
    private FiliereModel $filiereModel;
    
    public function __construct() {
        $this->checkAdminAuth();
        $this->moduleModel = new ModuleModel();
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
     * List all modules
     */
    public function index(): void {
        $modules = $this->moduleModel->getAll();
        require __DIR__ . '/../views/admin/modules/liste.php';
    }
    
    /**
     * Create new module
     */
    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processCreate();
        } else {
            $filieres = $this->filiereModel->getAll();
            require __DIR__ . '/../views/admin/modules/ajouter.php';
        }
    }
    
    /**
     * Process module creation
     */
    private function processCreate(): void {
        $data = [
            'code_m' => $_POST['code_m'],
            'nom_m' => $_POST['nom_m'],
            'volume_horaire' => (int)$_POST['volume_horaire'],
            'code_f' => $_POST['code_f']
        ];
        
        if ($this->moduleModel->create($data)) {
            $_SESSION['success'] = "Module added successfully";
            header('Location: index.php?page=modules');
        } else {
            $_SESSION['erreur'] = "Error adding module";
            header('Location: index.php?page=modules&action=ajouter');
        }
        exit();
    }
    
    /**
     * Edit module
     */
    public function edit(): void {
        $id = (int)($_GET['id'] ?? 0);
        
        if (!$id) {
            header('Location: index.php?page=modules');
            exit();
        }
        
        $module = $this->moduleModel->getById($id);
        
        if (!$module) {
            header('Location: index.php?page=modules');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processEdit($id);
        } else {
            $filieres = $this->filiereModel->getAll();
            require __DIR__ . '/../views/admin/modules/modifier.php';
        }
    }
    
    /**
     * Process module update
     */
    private function processEdit(int $id): void {
        $data = [
            'code_m' => $_POST['code_m'],
            'nom_m' => $_POST['nom_m'],
            'volume_horaire' => (int)$_POST['volume_horaire'],
            'code_f' => $_POST['code_f']
        ];
        
        if ($this->moduleModel->update($id, $data)) {
            $_SESSION['success'] = "Module updated successfully";
            header('Location: index.php?page=modules');
        } else {
            $_SESSION['erreur'] = "Error updating module";
            header('Location: index.php?page=modules&action=modifier&id=' . $id);
        }
        exit();
    }
    
    /**
     * Delete module
     */
    public function delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        
        if ($id) {
            $this->moduleModel->delete($id);
            $_SESSION['success'] = "Module deleted successfully";
        }
        
        header('Location: index.php?page=modules');
        exit();
    }
}
