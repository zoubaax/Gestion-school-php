<?php
require_once '../../includes/auth_check_admin.php';
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: liste.php');
    exit();
}

$pdo = getConnexion();

try {
    // Vérifier si le code existe déjà
    $stmt = $pdo->prepare("SELECT codef FROM filieres WHERE codef = ?");
    $stmt->execute([$_POST['codef']]);
    if ($stmt->fetch()) {
        $_SESSION['erreur'] = "Ce code existe déjà";
        header('Location: ajouter.php');
        exit();
    }
    
    // Insertion
    $stmt = $pdo->prepare("
        INSERT INTO filieres (codef, intitulef, responsable, nbplaces, created_at)
        VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP)
    ");
    
    $stmt->execute([
        $_POST['codef'],
        $_POST['intitulef'],
        $_POST['responsable'] ?: null,
        $_POST['nbplaces'] ?: null
    ]);
    
    $_SESSION['success'] = "Filière ajoutée avec succès";
    
} catch (Exception $e) {
    $_SESSION['erreur'] = $e->getMessage();
}

header('Location: liste.php');
exit();
?>