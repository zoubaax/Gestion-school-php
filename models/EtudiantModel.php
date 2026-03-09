<?php
require_once __DIR__ . '/Database.php';

/**
 * Etudiant Model - Handles all student-related database operations
 */
class EtudiantModel {
    private PDO $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Get all students with optional filtering
     * @param string $recherche Search term
     * @param string $filiere_filter Filiere code filter
     * @return array
     */
    public function getAll(string $recherche = '', string $filiere_filter = ''): array {
        $sql = "SELECT e.*, f.intitulef 
                FROM etudiants e 
                LEFT JOIN filieres f ON e.filiere = f.codef 
                WHERE 1=1";
        $params = [];
        
        if (!empty($recherche)) {
            $sql .= " AND (e.nom ILIKE ? OR e.prenom ILIKE ? OR e.code ILIKE ?)";
            $params[] = "%$recherche%";
            $params[] = "%$recherche%";
            $params[] = "%$recherche%";
        }
        
        if (!empty($filiere_filter)) {
            $sql .= " AND e.filiere = ?";
            $params[] = $filiere_filter;
        }
        
        $sql .= " ORDER BY e.code";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Get student by code
     * @param string $code
     * @return array|null
     */
    public function getByCode(string $code): ?array {
        $stmt = $this->db->prepare("
            SELECT e.*, f.intitulef 
            FROM etudiants e 
            LEFT JOIN filieres f ON e.filiere = f.codef 
            WHERE e.code = ?
        ");
        $stmt->execute([$code]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Check if student code exists
     * @param string $code
     * @return bool
     */
    public function codeExists(string $code): bool {
        $stmt = $this->db->prepare("SELECT code FROM etudiants WHERE code = ?");
        $stmt->execute([$code]);
        return (bool) $stmt->fetch();
    }
    
    /**
     * Create new student
     * @param array $data Student data
     * @return bool
     */
    public function create(array $data): bool {
        $stmt = $this->db->prepare("
            INSERT INTO etudiants (code, nom, prenom, filiere, note, photo, date_naissance, email, telephone, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)
        ");
        
        return $stmt->execute([
            $data['code'],
            $data['nom'],
            $data['prenom'],
            $data['filiere'] ?: null,
            $data['note'] ?? null,
            $data['photo'] ?? null,
            $data['date_naissance'] ?: null,
            $data['email'] ?: null,
            $data['telephone'] ?: null
        ]);
    }
    
    /**
     * Update student
     * @param string $code
     * @param array $data
     * @return bool
     */
    public function update(string $code, array $data): bool {
        $stmt = $this->db->prepare("
            UPDATE etudiants 
            SET nom = ?, prenom = ?, filiere = ?, note = ?, 
                photo = COALESCE(?, photo), date_naissance = ?, email = ?, telephone = ?
            WHERE code = ?
        ");
        
        return $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['filiere'] ?: null,
            $data['note'] ?? null,
            $data['photo'] ?? null,
            $data['date_naissance'] ?: null,
            $data['email'] ?: null,
            $data['telephone'] ?: null,
            $code
        ]);
    }
    
    /**
     * Delete student
     * @param string $code
     * @return bool
     */
    public function delete(string $code): bool {
        $stmt = $this->db->prepare("DELETE FROM etudiants WHERE code = ?");
        return $stmt->execute([$code]);
    }
    
    /**
     * Get statistics for dashboard
     * @return array
     */
    public function getStats(): array {
        $stats = [];
        
        $result = $this->db->query("SELECT COUNT(*) as total FROM etudiants");
        $stats['total_etudiants'] = $result->fetch()['total'];
        
        $result = $this->db->query("SELECT COUNT(*) as total FROM etudiants WHERE Note >= 10");
        $stats['reçus'] = $result->fetch()['total'];
        
        $result = $this->db->query("SELECT COUNT(*) as total FROM etudiants WHERE Note < 10 OR Note IS NULL");
        $stats['ajournes'] = $result->fetch()['total'];
        
        $result = $this->db->query("SELECT AVG(Note) as moyenne FROM etudiants WHERE Note IS NOT NULL");
        $stats['moyenne'] = round($result->fetch()['moyenne'] ?? 0, 2);
        
        return $stats;
    }
    
    /**
     * Get best student
     * @return array|null
     */
    public function getBestStudent(): ?array {
        $stmt = $this->db->query("
            SELECT e.*, f.IntituleF 
            FROM etudiants e 
            LEFT JOIN filieres f ON e.Filiere = f.CodeF 
            WHERE e.Note IS NOT NULL 
            ORDER BY e.Note DESC 
            LIMIT 1
        ");
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Get mention based on note
     * @param float|null $note
     * @return string
     */
    public static function getMention(?float $note): string {
        if ($note === null) return 'Non évalué';
        if ($note >= 16) return 'Très Bien';
        if ($note >= 14) return 'Bien';
        if ($note >= 12) return 'Assez Bien';
        if ($note >= 10) return 'Passable';
        return 'Insuffisant';
    }
    
    /**
     * Get CSS class for note color
     * @param float|null $note
     * @return string
     */
    public static function getNoteColor(?float $note): string {
        if ($note === null) return 'text-gray-400';
        if ($note >= 12) return 'text-green-600 font-bold';
        if ($note >= 10) return 'text-orange-600';
        return 'text-red-600';
    }
}
