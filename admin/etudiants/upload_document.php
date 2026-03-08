<?php
require_once '../../includes/auth_check_admin.php';
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: liste.php');
    exit();
}

if (!isset($_POST['etudiant_id']) || !isset($_FILES['document'])) {
    header('Location: detail.php?code=' . $_POST['etudiant_id']);
    exit();
}

$pdo = getConnexion();

try {
    $pdo->beginTransaction();
    
    $etudiant_id = $_POST['etudiant_id'];
    $type_doc = $_POST['type_doc'];
    
    // Vérifications du fichier
    if ($_FILES['document']['error'] != UPLOAD_ERR_OK) {
        throw new Exception("Erreur lors de l'upload");
    }
    
    if ($_FILES['document']['size'] > 5242880) {
        throw new Exception("Le fichier ne doit pas dépasser 5 Mo");
    }
    
    $file_info = pathinfo($_FILES['document']['name']);
    $extension = strtolower($file_info['extension']);
    
    if ($extension != 'pdf') {
        throw new Exception("Seuls les fichiers PDF sont acceptés");
    }
    
    $mime_type = mime_content_type($_FILES['document']['tmp_name']);
    if ($mime_type != 'application/pdf') {
        throw new Exception("Type MIME invalide");
    }
    
    // Sauvegarde du fichier
    $upload_dir = '../../uploads/documents/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    $new_filename = 'doc_' . $etudiant_id . '_' . time() . '.pdf';
    $destination = $upload_dir . $new_filename;
    
    if (!move_uploaded_file($_FILES['document']['tmp_name'], $destination)) {
        throw new Exception("Erreur lors de la sauvegarde du fichier");
    }
    
    // Enregistrement en base
    $stmt = $pdo->prepare("
        INSERT INTO documents (etudiant_id, type_doc, nom_fichier, chemin, taille, mime_type, uploaded_by, uploaded_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)
    ");
    
    $stmt->execute([
        $etudiant_id,
        $type_doc,
        $_FILES['document']['name'],
        'uploads/documents/' . $new_filename,
        $_FILES['document']['size'],
        $mime_type,
        $_SESSION['user_id']
    ]);
    
    $pdo->commit();
    
    $_SESSION['success'] = "Document uploadé avec succès";
    
} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['erreur'] = $e->getMessage();
}

header('Location: detail.php?code=' . $etudiant_id);
exit();
?>