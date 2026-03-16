<?php
require_once __DIR__ . '/Database.php';

/**
 * SalleModel - Handles all room-related database operations
 */
class SalleModel {
    private PDO $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Get all rooms
     * @return array
     */
    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM salles ORDER BY nom_salle");
        return $stmt->fetchAll();
    }
    
    /**
     * Get room by ID
     * @param int $id
     * @return array|null
     */
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM salles WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Create new room
     * @param array $data
     * @return bool
     */
    public function create(array $data): bool {
        $stmt = $this->db->prepare("
            INSERT INTO salles (nom_salle, capacite, type_salle)
            VALUES (?, ?, ?)
        ");
        
        return $stmt->execute([
            $data['nom_salle'],
            $data['capacite'] ?: null,
            $data['type_salle'] ?: 'Cours'
        ]);
    }
    
    /**
     * Update room
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("
            UPDATE salles 
            SET nom_salle = ?, capacite = ?, type_salle = ?
            WHERE id = ?
        ");
        
        return $stmt->execute([
            $data['nom_salle'],
            $data['capacite'] ?: null,
            $data['type_salle'] ?: 'Cours',
            $id
        ]);
    }
    
    /**
     * Delete room
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM salles WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
