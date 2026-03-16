<?php
/**
 * Main Router - Single Entry Point
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/models/Database.php';

// Get page and action from URL
$page = $_GET['page'] ?? 'login';
$action = $_GET['action'] ?? 'index';

// Router logic
switch ($page) {
    // Auth routes
    case 'login':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->login();
        break;
        
    case 'authenticate':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->authenticate();
        break;
        
    case 'logout':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;
    
    // Admin routes - Dashboard
    case 'dashboard':
        require_once __DIR__ . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->dashboard();
        break;
    
    // Admin routes - Etudiants
    case 'etudiants':
        require_once __DIR__ . '/controllers/EtudiantController.php';
        $controller = new EtudiantController();
        
        switch ($action) {
            case 'index':
            default:
                $controller->index();
                break;
            case 'ajouter':
                $controller->create();
                break;
            case 'modifier':
                $controller->edit();
                break;
            case 'detail':
                $controller->show();
                break;
            case 'supprimer':
                $controller->delete();
                break;
        }
        break;
    
    // Admin routes - Filieres
    case 'filieres':
        require_once __DIR__ . '/controllers/FiliereController.php';
        $controller = new FiliereController();
        
        switch ($action) {
            case 'index':
            default:
                $controller->index();
                break;
            case 'ajouter':
                $controller->create();
                break;
            case 'modifier':
                $controller->edit();
                break;
            case 'supprimer':
                $controller->delete();
                break;
        }
        break;

    // Admin routes - Modules
    case 'modules':
        require_once __DIR__ . '/controllers/ModuleController.php';
        $controller = new ModuleController();
        
        switch ($action) {
            case 'index':
            default:
                $controller->index();
                break;
            case 'ajouter':
                $controller->create();
                break;
            case 'modifier':
                $controller->edit();
                break;
            case 'supprimer':
                $controller->delete();
                break;
        }
        break;

    // Time table routes
    case 'emploi':
        require_once __DIR__ . '/controllers/EmploiController.php';
        $controller = new EmploiController();
        
        switch ($action) {
            case 'index':
            default:
                $controller->index();
                break;
            case 'ajouter':
                $controller->create();
                break;
            case 'supprimer':
                $controller->delete();
                break;
        }
        break;

    // Room management routes
    case 'salles':
        require_once __DIR__ . '/controllers/SalleController.php';
        $controller = new SalleController();
        
        switch ($action) {
            case 'index':
            default:
                $controller->index();
                break;
            case 'ajouter':
                $controller->create();
                break;
            case 'modifier':
                $controller->edit();
                break;
            case 'supprimer':
                $controller->delete();
                break;
        }
        break;

    // User routes
    case 'profil':
        require_once __DIR__ . '/controllers/UserController.php';
        $controller = new UserController();
        $controller->profile();
        break;
        
    case 'notes':
        require_once __DIR__ . '/controllers/UserController.php';
        $controller = new UserController();
        $controller->notes();
        break;
        
    case 'documents':
        require_once __DIR__ . '/controllers/UserController.php';
        $controller = new UserController();
        $controller->documents();
        break;
        
    case 'changer_password':
        require_once __DIR__ . '/controllers/UserController.php';
        $controller = new UserController();
        $controller->changePassword();
        break;
    
    // Default - 404
    default:
        http_response_code(404);
        echo "Page not found";
        break;
}
