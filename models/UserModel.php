<?php
require_once __DIR__ . '/Database.php';

/**
 * User Model - Handles all user-related database operations
 */
class UserModel {
    private PDO $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Get user by login
     * @param string $login
     * @return array|null
     */
    public function getByLogin(string $login): ?array {
        $stmt = $this->db->prepare("SELECT * FROM utilisateurs WHERE login = ?");
        $stmt->execute([$login]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Get user by ID
     * @param int $id
     * @return array|null
     */
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM utilisateurs WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Verify user credentials
     * @param string $login
     * @param string $password
     * @return array|null
     */
    public function authenticate(string $login, string $password): ?array {
        $user = $this->getByLogin($login);
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        
        return null;
    }
    
    /**
     * Update last connection timestamp
     * @param int $id
     * @return bool
     */
    public function updateLastConnection(int $id): bool {
        $stmt = $this->db->prepare("
            UPDATE utilisateurs 
            SET derniere_connexion = CURRENT_TIMESTAMP 
            WHERE id = ?
        ");
        return $stmt->execute([$id]);
    }
    
    /**
     * Update password
     * @param int $id
     * @param string $newPassword
     * @return bool
     */
    public function updatePassword(int $id, string $newPassword): bool {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE utilisateurs SET password = ? WHERE id = ?");
        return $stmt->execute([$hash, $id]);
    }
    
    /**
     * Check if user is admin
     * @param int $id
     * @return bool
     */
    public function isAdmin(int $id): bool {
        $stmt = $this->db->prepare("SELECT id FROM utilisateurs WHERE id = ? AND role = 'admin'");
        $stmt->execute([$id]);
        return (bool) $stmt->fetch();
    }
}
