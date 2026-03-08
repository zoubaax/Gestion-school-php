<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header('Location: ../login.php?erreur=acces');
    exit();
}

require_once dirname(__DIR__) . '/config/database.php';
$pdo = getConnexion();

$stmt = $pdo->prepare("SELECT id, etudiant_id FROM utilisateurs WHERE id = ? AND role = 'user'");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header('Location: ../login.php?erreur=acces');
    exit();
}

$_SESSION['etudiant_id'] = $user['etudiant_id'];
?>