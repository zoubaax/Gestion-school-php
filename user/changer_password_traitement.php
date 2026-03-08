<?php
require_once '../includes/auth_check_user.php';
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: profil.php');
    exit();
}

$current = $_POST['current_password'] ?? '';
$new = $_POST['new_password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if (empty($current) || empty($new) || empty($confirm)) {
    $_SESSION['erreur'] = "Tous les champs sont obligatoires";
    header('Location: changer_password.php');
    exit();
}

if ($new !== $confirm) {
    $_SESSION['erreur'] = "Les nouveaux mots de passe ne correspondent pas";
    header('Location: changer_password.php');
    exit();
}

if (strlen($new) < 8) {
    $_SESSION['erreur'] = "Le mot de passe doit contenir au moins 8 caractères";
    header('Location: changer_password.php');
    exit();
}

$pdo = getConnexion();

try {
    // Vérifier l'ancien mot de passe
    $stmt = $pdo->prepare("SELECT password FROM utilisateurs WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    if (!password_verify($current, $user['password'])) {
        $_SESSION['erreur'] = "Mot de passe actuel incorrect";
        header('Location: changer_password.php');
        exit();
    }
    
    // Mettre à jour le mot de passe
    $new_hash = password_hash($new, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE utilisateurs SET password = ? WHERE id = ?");
    $stmt->execute([$new_hash, $_SESSION['user_id']]);
    
    $_SESSION['success'] = "Mot de passe changé avec succès";
    header('Location: profil.php');
    exit();
    
} catch (Exception $e) {
    $_SESSION['erreur'] = "Erreur lors du changement";
    header('Location: changer_password.php');
    exit();
}
?>