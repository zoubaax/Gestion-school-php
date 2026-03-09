<?php
require_once __DIR__ . '/Database.php';

/**
 * Document Model - Handles all document-related database operations
 */
class DocumentModel {
    private PDO $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Get all documents for a student
     * @param string $etudiant_id
     * @return array
     */
    public function getByEtudiant(string $etudiant_id): array {
        $stmt = $this->db->prepare("
            SELECT d.*, u.login as uploaded_by_name
            FROM documents d
            JOIN utilisateurs u ON d.uploaded_by = u.id
            WHERE d.etudiant_id = ?
            ORDER BY d.uploaded_at DESC
        ");
        $stmt->execute([$etudiant_id]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get document by ID
     * @param int $id
     * @return array|null
     */
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("
            SELECT d.*, u.login as uploaded_by_name
            FROM documents d
            JOIN utilisateurs u ON d.uploaded_by = u.id
            WHERE d.id = ?
        ");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Create new document record
     * @param array $data
     * @return bool
     */
    public function create(array $data): bool {
        $stmt = $this->db->prepare("
            INSERT INTO documents (etudiant_id, type_doc, nom_fichier, chemin, taille, mime_type, uploaded_by, uploaded_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)
        ");
        
        return $stmt->execute([
            $data['etudiant_id'],
            $data['type_doc'],
            $data['nom_fichier'],
            $data['chemin'],
            $data['taille'],
            $data['mime_type'],
            $data['uploaded_by']
        ]);
    }
    
    /**
     * Delete document
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM documents WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    /**
     * Get total document count
     * @return int
     */
    public function getCount(): int {
        $result = $this->db->query("SELECT COUNT(*) as total FROM documents");
        return (int) $result->fetch()['total'];
    }
    
    /**
     * Get document types
     * @return array
     */
    public function getTypes(): array {
        return ['releve_notes', 'attestation', 'autre'];
    }
}
