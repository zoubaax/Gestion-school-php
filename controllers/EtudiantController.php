<?php
require_once __DIR__ . '/../models/EtudiantModel.php';
require_once __DIR__ . '/../models/FiliereModel.php';

/**
 * EtudiantController - Handles student CRUD operations
 */
class EtudiantController {
    private EtudiantModel $etudiantModel;
    private FiliereModel $filiereModel;
    
    public function __construct() {
        $this->checkAdminAuth();
        $this->etudiantModel = new EtudiantModel();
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
     * List all students
     */
    public function index(): void {
        $recherche = $_GET['recherche'] ?? '';
        $filiere_filter = $_GET['filiere'] ?? '';
        
        $etudiants = $this->etudiantModel->getAll($recherche, $filiere_filter);
        $filieres = $this->filiereModel->getAll();
        
        require __DIR__ . '/../views/admin/etudiants/liste.php';
    }
    
    /**
     * Create new student (show form or process)
     */
    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processCreate();
        } else {
            $filieres = $this->filiereModel->getAll();
            require __DIR__ . '/../views/admin/etudiants/ajouter.php';
        }
    }
    
    /**
     * Process student creation
     */
    private function processCreate(): void {
        // Check if code exists
        if ($this->etudiantModel->codeExists($_POST['code'])) {
            $_SESSION['erreur'] = "Ce code existe déjà";
            header('Location: index.php?page=etudiants&action=ajouter');
            exit();
        }
        
        // Handle photo upload
        $photo_path = $this->handlePhotoUpload($_POST['code']);
        
        $data = [
            'code' => $_POST['code'],
            'nom' => $_POST['nom'],
            'prenom' => $_POST['prenom'],
            'filiere' => $_POST['filiere'] ?? '',
            'note' => $_POST['note'] ?? null,
            'photo' => $photo_path,
            'date_naissance' => $_POST['date_naissance'] ?? '',
            'email' => $_POST['email'] ?? '',
            'telephone' => $_POST['telephone'] ?? ''
        ];
        
        if ($this->etudiantModel->create($data)) {
            $_SESSION['success'] = "Étudiant ajouté avec succès";
            header('Location: index.php?page=etudiants');
        } else {
            $_SESSION['erreur'] = "Erreur lors de l'ajout";
            header('Location: index.php?page=etudiants&action=ajouter');
        }
        exit();
    }
    
    /**
     * Edit student (show form or process)
     */
    public function edit(): void {
        $code = $_GET['code'] ?? '';
        
        if (!$code) {
            header('Location: index.php?page=etudiants');
            exit();
        }
        
        $etudiant = $this->etudiantModel->getByCode($code);
        
        if (!$etudiant) {
            header('Location: index.php?page=etudiants');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processEdit($code);
        } else {
            $filieres = $this->filiereModel->getAll();
            require __DIR__ . '/../views/admin/etudiants/modifier.php';
        }
    }
    
    /**
     * Process student update
     */
    private function processEdit(string $code): void {
        // Handle photo upload
        $photo_path = $this->handlePhotoUpload($code);
        
        $data = [
            'nom' => $_POST['nom'],
            'prenom' => $_POST['prenom'],
            'filiere' => $_POST['filiere'] ?? '',
            'note' => $_POST['note'] ?? null,
            'photo' => $photo_path,
            'date_naissance' => $_POST['date_naissance'] ?? '',
            'email' => $_POST['email'] ?? '',
            'telephone' => $_POST['telephone'] ?? ''
        ];
        
        if ($this->etudiantModel->update($code, $data)) {
            $_SESSION['success'] = "Étudiant modifié avec succès";
            header('Location: index.php?page=etudiants');
        } else {
            $_SESSION['erreur'] = "Erreur lors de la modification";
            header('Location: index.php?page=etudiants&action=modifier&code=' . $code);
        }
        exit();
    }
    
    /**
     * Show student details
     */
    public function show(): void {
        $code = $_GET['code'] ?? '';
        
        if (!$code) {
            header('Location: index.php?page=etudiants');
            exit();
        }
        
        $etudiant = $this->etudiantModel->getByCode($code);
        
        if (!$etudiant) {
            header('Location: index.php?page=etudiants');
            exit();
        }
        
        require __DIR__ . '/../views/admin/etudiants/detail.php';
    }
    
    /**
     * Delete student
     */
    public function delete(): void {
        $code = $_GET['code'] ?? '';
        
        if ($code) {
            $this->etudiantModel->delete($code);
        }
        
        header('Location: index.php?page=etudiants');
        exit();
    }
    
    /**
     * Handle photo upload
     * @param string $code Student code
     * @return string|null Photo path or null
     */
    private function handlePhotoUpload(string $code): ?string {
        if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        
        $upload_dir = __DIR__ . '/../uploads/photos/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_info = pathinfo($_FILES['photo']['name']);
        $extension = strtolower($file_info['extension']);
        
        // Validate file size (max 2MB)
        if ($_FILES['photo']['size'] > 2097152) {
            return null;
        }
        
        // Validate extension
        if (!in_array($extension, ['jpg', 'jpeg', 'png'])) {
            return null;
        }
        
        // Validate MIME type
        $mime_type = mime_content_type($_FILES['photo']['tmp_name']);
        if (!in_array($mime_type, ['image/jpeg', 'image/png'])) {
            return null;
        }
        
        $new_filename = 'photo_' . $code . '.' . $extension;
        $destination = $upload_dir . $new_filename;
        
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $destination)) {
            return 'uploads/photos/' . $new_filename;
        }
        
        return null;
    }
}
