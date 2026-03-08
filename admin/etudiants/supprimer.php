<?php
require_once '../../includes/auth_check_admin.php';
require_once '../../config/database.php';

if (!isset($_GET['code'])) {
    header('Location: liste.php');
    exit();
}

$pdo = getConnexion();

try {
    $pdo->beginTransaction();
    
    // Récupérer les informations avant suppression
    $stmt = $pdo->prepare("SELECT photo FROM etudiants WHERE code = ?");
    $stmt->execute([$_GET['code']]);
    $etudiant = $stmt->fetch();
    
    if ($etudiant) {
        // Supprimer la photo
        if ($etudiant['photo'] && file_exists('../../' . $etudiant['photo'])) {
            unlink('../../' . $etudiant['photo']);
        }
        
        // Supprimer l'utilisateur associé
        $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE etudiant_id = ?");
        $stmt->execute([$_GET['code']]);
        
        // Supprimer les documents
        $stmt = $pdo->prepare("SELECT chemin FROM documents WHERE etudiant_id = ?");
        $stmt->execute([$_GET['code']]);
        $documents = $stmt->fetchAll();
        
        foreach ($documents as $doc) {
            if (file_exists('../../' . $doc['chemin'])) {
                unlink('../../' . $doc['chemin']);
            }
        }
        
        // Supprimer l'étudiant
        $stmt = $pdo->prepare("DELETE FROM etudiants WHERE code = ?");
        $stmt->execute([$_GET['code']]);
    }
    
    $pdo->commit();
    
    $_SESSION['success'] = "Étudiant supprimé avec succès";
    
} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['erreur'] = "Erreur lors de la suppression";
}

header('Location: liste.php');
exit();
?>