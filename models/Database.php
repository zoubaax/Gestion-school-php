<?php
/**
 * Database Singleton Class
 * Provides a single PDO connection instance
 */
class Database {
    private static ?PDO $instance = null;
    
    private function __construct() {}
    
    /**
     * Get the single PDO instance
     * @return PDO
     */
    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $host = 'localhost';
            $port = '5001';
            $dbname = 'gestion_upf_php';
            $user = 'postgres';
            $pass = 'zoubaa';
            
            try {
                $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;options='--client_encoding=UTF8'";
                self::$instance = new PDO($dsn, $user, $pass);
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                die("Erreur de connexion PostgreSQL : " . $e->getMessage());
            }
        }
        return self::$instance;
    }
    
    /**
     * Prevent cloning
     */
    private function __clone() {}
}
