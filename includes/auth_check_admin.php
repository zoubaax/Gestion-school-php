<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php?erreur=acces');
    exit();
}

require_once dirname(__DIR__) . '/config/database.php';
$pdo = getConnexion();

// PostgreSQL utilise ? comme placeholder
$stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE id = :id AND role = 'admin'");
$stmt->execute([':id' => $_SESSION['user_id']]);

if ($stmt->rowCount() == 0) {
    session_destroy();
    header('Location: ../login.php?erreur=acces');
    exit();
}
?>