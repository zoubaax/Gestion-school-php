<?php
/**
 * Admin Authentication Check
 * Include this file in admin pages that require authentication
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php?page=login&erreur=acces');
    exit();
}
