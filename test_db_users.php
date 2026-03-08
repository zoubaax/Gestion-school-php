<?php
require_once 'config/database.php';

try {
    $pdo = getConnexion();
    $stmt = $pdo->query("SELECT login, password FROM utilisateurs;");
    $users = $stmt->fetchAll();
    echo "Users in database:\n";
    foreach ($users as $user) {
        echo "Login: " . $user['login'] . "\n";
        echo "Password hash: " . $user['password'] . "\n\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
