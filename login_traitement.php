<?php
session_start();
require_once 'config/database.php';


// DEBUG: Log POST data
file_put_contents('login_debug.log', "POST: " . print_r($_POST, true), FILE_APPEND);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

$login = trim($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($login) || empty($password)) {
    header('Location: login.php?erreur=1');
    exit();
}

try {
    $pdo = getConnexion();
    // PostgreSQL utilise des placeholders ?, ?, etc.
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE login = :login");
    $stmt->execute([':login' => $login]);
    $user = $stmt->fetch();

    // DEBUG: Log user and password check
    file_put_contents('login_debug.log', "User: " . print_r($user, true), FILE_APPEND);
    file_put_contents('login_debug.log', "Password entered: $password\n", FILE_APPEND);
    if ($user) {
        file_put_contents('login_debug.log', "Hash from DB: " . $user['password'] . "\n", FILE_APPEND);
        $verify = password_verify($password, $user['password']);
        file_put_contents('login_debug.log', "Password verify: " . ($verify ? 'OK' : 'FAIL') . "\n", FILE_APPEND);
    }

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['login'] = $user['login'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['etudiant_id'] = $user['etudiant_id'];
        $_SESSION['heure_connexion'] = date('Y-m-d H:i:s');
        // Mise à jour de la dernière connexion
        $update = $pdo->prepare("UPDATE utilisateurs SET derniere_connexion = CURRENT_TIMESTAMP WHERE id = :id");
        $update->execute([':id' => $user['id']]);
        setcookie('last_login', $login, time() + (30 * 24 * 3600), '/');
        if ($user['role'] == 'admin') {
            header('Location: admin/dashboard.php');
        } else {
            header('Location: user/profil.php');
        }
        exit();
    } else {
        header('Location: login.php?erreur=1');
        exit();
    }
} catch (PDOException $e) {
    error_log("Erreur PostgreSQL: " . $e->getMessage());
    header('Location: login.php?erreur=1');
    exit();
}
?>