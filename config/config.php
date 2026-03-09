<?php
/**
 * Configuration file
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Base URL
define('BASE_URL', '/');

// Upload paths
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('PHOTO_PATH', UPLOAD_PATH . 'photos/');
define('DOCUMENT_PATH', UPLOAD_PATH . 'documents/');
define('PHOTO_URL', 'uploads/photos/');
define('DOCUMENT_URL', 'uploads/documents/');

// Database configuration is in models/Database.php

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', '1');
