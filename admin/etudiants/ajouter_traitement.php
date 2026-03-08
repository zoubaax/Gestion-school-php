<?php
require_once '../../includes/auth_check_admin.php';
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: liste.php');
    exit();
}

$pdo = getConnexion();

try {
    $pdo->beginTransaction();
    
    // Vérifier si le code existe déjà
    $stmt = $pdo->prepare("SELECT code FROM etudiants WHERE code = ?");
    $stmt->execute([$_POST['code']]);
    if ($stmt->fetch()) {
        $_SESSION['erreur'] = "Ce code existe déjà";
        header('Location: ajouter.php');
        exit();
    }
    
    // Gestion de la photo
    $photo_path = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
        $upload_dir = '../../uploads/photos/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_info = pathinfo($_FILES['photo']['name']);
        $extension = strtolower($file_info['extension']);
        
        if ($_FILES['photo']['size'] > 2097152) {
            throw new Exception("La photo ne doit pas dépasser 2 Mo");
        }
        
        if (!in_array($extension, ['jpg', 'jpeg', 'png'])) {
            throw new Exception("Format de photo non autorisé");
        }
        
        $mime_type = mime_content_type($_FILES['photo']['tmp_name']);
        if (!in_array($mime_type, ['image/jpeg', 'image/png'])) {
            throw new Exception("Type MIME invalide");
        }
        
        $new_filename = 'photo_' . $_POST['code'] . '.' . $extension;
        $destination = $upload_dir . $new_filename;
        
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $destination)) {
            $photo_path = 'uploads/photos/' . $new_filename;
        }
    }
    
    // Insertion de l'étudiant
    $stmt = $pdo->prepare("
        INSERT INTO etudiants (code, nom, prenom, filiere, note, photo, date_naissance, email, telephone, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)
    ");
    
    $note = !empty($_POST['note']) ? $_POST['note'] : null;
    $date_naissance = !empty($_POST['date_naissance']) ? $_POST['date_naissance'] : null;
    
    $stmt->execute([
        $_POST['code'],
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['filiere'] ?: null,
        $note,
        $photo_path,
        $date_naissance,
        $_POST['email'] ?: null,
        $_POST['telephone'] ?: null
    ]);
    
    $pdo->commit();
    
    $_SESSION['success'] = "Étudiant ajouté avec succès";
    header('Location: liste.php');
    exit();
    
} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['erreur'] = $e->getMessage();
    header('Location: ajouter.php');
    exit();
}
?>