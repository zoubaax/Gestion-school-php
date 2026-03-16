<?php
require_once __DIR__ . '/Database.php';

/**
 * Module Model - Handles all module-related database operations
 */
class ModuleModel {
    private PDO $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Get all modules with their associated filiere title
     * @return array
     */
    public function getAll(): array {
        $sql = "
            SELECT m.*, f.IntituleF as filiere_label 
            FROM modules m 
            LEFT JOIN filieres f ON m.code_f = f.CodeF 
            ORDER BY m.code_m
        ";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Get module by ID
     * @param int $id
     * @return array|null
     */
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM modules WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Create new module
     * @param array $data
     * @return bool
     */
    public function create(array $data): bool {
        $stmt = $this->db->prepare("
            INSERT INTO modules (code_m, nom_m, volume_horaire, code_f)
            VALUES (?, ?, ?, ?)
        ");
        
        return $stmt->execute([
            $data['code_m'],
            $data['nom_m'],
            $data['volume_horaire'] ?: null,
            $data['code_f']
        ]);
    }
    
    /**
     * Update module
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("
            UPDATE modules 
            SET code_m = ?, nom_m = ?, volume_horaire = ?, code_f = ?
            WHERE id = ?
        ");
        
        return $stmt->execute([
            $data['code_m'],
            $data['nom_m'],
            $data['volume_horaire'] ?: null,
            $data['code_f'],
            $id
        ]);
    }
    
    /**
     * Delete module
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM modules WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
