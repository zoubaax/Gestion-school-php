<?php
require_once __DIR__ . '/Database.php';

/**
 * EmploiModel - Handles all time-table related database operations
 */
class EmploiModel {
    private PDO $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Get all schedule slots for a specific filiere
     * @param string $filiere_code
     * @return array
     */
    public function getByFiliere(string $filiere_code): array {
        $sql = "
            SELECT e.*, m.nom_m, m.code_m, s.nom_salle 
            FROM emploi_temps e 
            JOIN modules m ON e.module_id = m.id 
            LEFT JOIN salles s ON e.salle_id = s.id 
            WHERE e.filiere_code = ? 
            ORDER BY 
                CASE 
                    WHEN jour = 'Lundi' THEN 1
                    WHEN jour = 'Mardi' THEN 2
                    WHEN jour = 'Mercredi' THEN 3
                    WHEN jour = 'Jeudi' THEN 4
                    WHEN jour = 'Vendredi' THEN 5
                    WHEN jour = 'Samedi' THEN 6
                END, 
                e.heure_debut
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$filiere_code]);
        return $stmt->fetchAll();
    }
    
    /**
     * Create a new schedule slot
     * @param array $data
     * @return bool
     */
    public function create(array $data): bool {
        $stmt = $this->db->prepare("
            INSERT INTO emploi_temps (filiere_code, module_id, jour, heure_debut, heure_fin, salle_id, professeur)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        return $stmt->execute([
            $data['filiere_code'],
            $data['module_id'],
            $data['jour'],
            $data['heure_debut'],
            $data['heure_fin'],
            $data['salle_id'] ?? null,
            $data['professeur'] ?? null
        ]);
    }
    
    /**
     * Delete a schedule slot
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM emploi_temps WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Check for time conflicts in the same room or for same filiere
     */
    public function hasConflict(string $filiere_code, string $jour, string $start, string $end, ?int $salle_id = null): bool {
        $sql = "
            SELECT COUNT(*) FROM emploi_temps 
            WHERE jour = ? 
            AND (
                (heure_debut < ? AND heure_fin > ?) -- Overlaps
            )
            AND (filiere_code = ? OR salle_id = ?)
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$jour, $end, $start, $filiere_code, $salle_id]);
        return (int)$stmt->fetchColumn() > 0;
    }
}
