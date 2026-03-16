<?php
require_once __DIR__ . '/../models/EmploiModel.php';
require_once __DIR__ . '/../models/FiliereModel.php';
require_once __DIR__ . '/../models/ModuleModel.php';
require_once __DIR__ . '/../models/SalleModel.php';

/**
 * EmploiController - Handles time-table management
 */
class EmploiController {
    private EmploiModel $emploiModel;
    private FiliereModel $filiereModel;
    private ModuleModel $moduleModel;
    private SalleModel $salleModel;
    
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit();
        }
        $this->emploiModel = new EmploiModel();
        $this->filiereModel = new FiliereModel();
        $this->moduleModel = new ModuleModel();
        $this->salleModel = new SalleModel();
    }
    
    /**
     * View time-table for a filiere
     */
    public function index(): void {
        $filiere_code = $_GET['filiere'] ?? '';
        $filieres = $this->filiereModel->getAll();
        
        $emploi = [];
        if ($filiere_code) {
            $emploi = $this->emploiModel->getByFiliere($filiere_code);
        } elseif ($_SESSION['role'] === 'user') {
            // If student, get their filiere
            require_once __DIR__ . '/../models/UserModel.php';
            $userModel = new UserModel();
            $user = $userModel->getById($_SESSION['user_id']);
            if ($user && $user['etudiant_id']) {
                require_once __DIR__ . '/../models/EtudiantModel.php';
                $etudiantModel = new EtudiantModel();
                $etudiant = $etudiantModel->getByCode($user['etudiant_id']);
                if ($etudiant) {
                    $filiere_code = $etudiant['filiere'];
                    $emploi = $this->emploiModel->getByFiliere($filiere_code);
                }
            }
        }
        
        require __DIR__ . '/../views/admin/emploi/liste.php';
    }
    
    /**
     * Admin: Add a slot
     */
    public function create(): void {
        $this->checkAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'filiere_code' => $_POST['filiere_code'],
                'module_id' => $_POST['module_id'],
                'jour' => $_POST['jour'],
                'heure_debut' => $_POST['heure_debut'],
                'heure_fin' => $_POST['heure_fin'],
                'salle_id' => $_POST['salle_id'] ?: null,
                'professeur' => $_POST['professeur']
            ];
            
            if ($this->emploiModel->create($data)) {
                $_SESSION['success'] = "Schedule slot added successfully";
                header('Location: index.php?page=emploi&filiere=' . $data['filiere_code']);
            } else {
                $_SESSION['erreur'] = "Error adding schedule slot";
                header('Location: index.php?page=emploi&action=ajouter');
            }
            exit();
        }
        
        $filieres = $this->filiereModel->getAll();
        $modules = $this->moduleModel->getAll();
        $salles = $this->salleModel->getAll();
        require __DIR__ . '/../views/admin/emploi/ajouter.php';
    }
    
    /**
     * Admin: Delete a slot
     */
    public function delete(): void {
        $this->checkAdmin();
        $id = (int)($_GET['id'] ?? 0);
        $filiere = $_GET['filiere'] ?? '';
        
        if ($id) {
            $this->emploiModel->delete($id);
            $_SESSION['success'] = "Slot deleted";
        }
        
        header('Location: index.php?page=emploi&filiere=' . $filiere);
        exit();
    }
    
    private function checkAdmin(): void {
        if ($_SESSION['role'] !== 'admin') {
            header('Location: index.php?page=dashboard');
            exit();
        }
    }
}
