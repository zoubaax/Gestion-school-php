<?php
function getConnexion() {
    $host = 'localhost';
    $port = '5001';
    $dbname = 'gestion_upf_php';
    $user = 'postgres';  // Utilisateur par défaut PostgreSQL
    $pass = 'zoubaa';          // Votre mot de passe PostgreSQL
    
    try {
        $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;options='--client_encoding=UTF8'";
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        die("Erreur de connexion PostgreSQL : " . $e->getMessage());
    }
}
?>