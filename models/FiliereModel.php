<?php
require_once __DIR__ . '/Database.php';

/**
 * Filiere Model - Handles all filiere-related database operations
 */
class FiliereModel {
    private PDO $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Get all filieres
     * @return array
     */
    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM filieres ORDER BY codef");
        return $stmt->fetchAll();
    }
    
    /**
     * Get all filieres with student count
     * @return array
     */
    public function getAllWithCount(): array {
        $sql = "
            SELECT f.*, COUNT(e.code) as nb_etudiants 
            FROM filieres f 
            LEFT JOIN etudiants e ON f.codef = e.filiere 
            GROUP BY f.codef 
            ORDER BY f.codef
        ";
        return $this->db->query($sql)->fetchAll();
    }
    
    /**
     * Get filiere by code
     * @param string $code
     * @return array|null
     */
    public function getByCode(string $code): ?array {
        $stmt = $this->db->prepare("SELECT * FROM filieres WHERE codef = ?");
        $stmt->execute([$code]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Create new filiere
     * @param array $data
     * @return bool
     */
    public function create(array $data): bool {
        $stmt = $this->db->prepare("
            INSERT INTO filieres (codef, intitulef, responsable, nbplaces, created_at)
            VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP)
        ");
        
        return $stmt->execute([
            $data['codef'],
            $data['intitulef'],
            $data['responsable'] ?: null,
            $data['nbplaces'] ?: null
        ]);
    }
    
    /**
     * Update filiere
     * @param string $code
     * @param array $data
     * @return bool
     */
    public function update(string $code, array $data): bool {
        $stmt = $this->db->prepare("
            UPDATE filieres 
            SET intitulef = ?, responsable = ?, nbplaces = ?
            WHERE codef = ?
        ");
        
        return $stmt->execute([
            $data['intitulef'],
            $data['responsable'] ?: null,
            $data['nbplaces'] ?: null,
            $code
        ]);
    }
    
    /**
     * Delete filiere
     * @param string $code
     * @return bool
     */
    public function delete(string $code): bool {
        $stmt = $this->db->prepare("DELETE FROM filieres WHERE codef = ?");
        return $stmt->execute([$code]);
    }
    
    /**
     * Get total count
     * @return int
     */
    public function getCount(): int {
        $result = $this->db->query("SELECT COUNT(*) as total FROM filieres");
        return (int) $result->fetch()['total'];
    }
}
