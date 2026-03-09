<?php
/**
 * User Authentication Check
 * Include this file in user pages that require authentication
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?page=login&erreur=acces');
    exit();
}
