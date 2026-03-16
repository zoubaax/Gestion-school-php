<?php
require_once __DIR__ . '/../models/SalleModel.php';

/**
 * SalleController - Handles rooms management
 */
class SalleController {
    private SalleModel $salleModel;
    
    public function __construct() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header('Location: index.php?page=login');
            exit();
        }
        $this->salleModel = new SalleModel();
    }
    
    /**
     * List all rooms
     */
    public function index(): void {
        $salles = $this->salleModel->getAll();
        require __DIR__ . '/../views/admin/salles/liste.php';
    }
    
    /**
     * Create new room
     */
    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nom_salle' => $_POST['nom_salle'],
                'capacite' => (int)$_POST['capacite'],
                'type_salle' => $_POST['type_salle']
            ];
            
            if ($this->salleModel->create($data)) {
                $_SESSION['success'] = "Room created successfully";
                header('Location: index.php?page=salles');
            } else {
                $_SESSION['erreur'] = "Error creating room (Name might already exist)";
                header('Location: index.php?page=salles&action=ajouter');
            }
            exit();
        }
        require __DIR__ . '/../views/admin/salles/ajouter.php';
    }
    
    /**
     * Edit room
     */
    public function edit(): void {
        $id = (int)($_GET['id'] ?? 0);
        $salle = $this->salleModel->getById($id);
        
        if (!$salle) {
            header('Location: index.php?page=salles');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nom_salle' => $_POST['nom_salle'],
                'capacite' => (int)$_POST['capacite'],
                'type_salle' => $_POST['type_salle']
            ];
            
            if ($this->salleModel->update($id, $data)) {
                $_SESSION['success'] = "Room updated successfully";
                header('Location: index.php?page=salles');
            } else {
                $_SESSION['erreur'] = "Error updating room";
                header('Location: index.php?page=salles&action=modifier&id=' . $id);
            }
            exit();
        }
        require __DIR__ . '/../views/admin/salles/modifier.php';
    }
    
    /**
     * Delete room
     */
    public function delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id) {
            $this->salleModel->delete($id);
            $_SESSION['success'] = "Room deleted";
        }
        header('Location: index.php?page=salles');
        exit();
    }
}
