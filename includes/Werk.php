<?php
/**
 * Model-Klasse für Kunstwerke
 */

class Werk {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Alle Werke abrufen
     */
    public function getAll($nur_veroeffentlicht = false) {
        $sql = "SELECT * FROM werke";
        if ($nur_veroeffentlicht) {
            $sql .= " WHERE ist_veroeffentlicht = 1";
        }
        $sql .= " ORDER BY sortierung DESC, jahr DESC, id DESC";
        
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Werk nach ID abrufen
     */
    public function getById($id) {
        $sql = "SELECT * FROM werke WHERE id = :id LIMIT 1";
        return $this->db->fetchOne($sql, ['id' => $id]);
    }
    
    /**
     * Neues Werk erstellen
     */
    public function create($data) {
        $sql = "INSERT INTO werke 
                (titel, jahr, technik, breite, hoehe, beschreibung, 
                 bild_dateiname, thumbnail_dateiname, ist_veroeffentlicht, sortierung) 
                VALUES 
                (:titel, :jahr, :technik, :breite, :hoehe, :beschreibung, 
                 :bild_dateiname, :thumbnail_dateiname, :ist_veroeffentlicht, :sortierung)";
        
        $params = [
            'titel' => $data['titel'],
            'jahr' => $data['jahr'],
            'technik' => $data['technik'],
            'breite' => $data['breite'],
            'hoehe' => $data['hoehe'],
            'beschreibung' => $data['beschreibung'] ?? null,
            'bild_dateiname' => $data['bild_dateiname'],
            'thumbnail_dateiname' => $data['thumbnail_dateiname'] ?? null,
            'ist_veroeffentlicht' => $data['ist_veroeffentlicht'] ?? 1,
            'sortierung' => $data['sortierung'] ?? 0
        ];
        
        $this->db->execute($sql, $params);
        return $this->db->lastInsertId();
    }
    
    /**
     * Werk aktualisieren
     */
    public function update($id, $data) {
        $sql = "UPDATE werke SET 
                titel = :titel,
                jahr = :jahr,
                technik = :technik,
                breite = :breite,
                hoehe = :hoehe,
                beschreibung = :beschreibung,
                ist_veroeffentlicht = :ist_veroeffentlicht,
                sortierung = :sortierung";
        
        $params = [
            'id' => $id,
            'titel' => $data['titel'],
            'jahr' => $data['jahr'],
            'technik' => $data['technik'],
            'breite' => $data['breite'],
            'hoehe' => $data['hoehe'],
            'beschreibung' => $data['beschreibung'] ?? null,
            'ist_veroeffentlicht' => $data['ist_veroeffentlicht'] ?? 1,
            'sortierung' => $data['sortierung'] ?? 0
        ];
        
        // Wenn neues Bild hochgeladen wurde
        if (!empty($data['bild_dateiname'])) {
            $sql .= ", bild_dateiname = :bild_dateiname";
            $params['bild_dateiname'] = $data['bild_dateiname'];
        }
        
        if (!empty($data['thumbnail_dateiname'])) {
            $sql .= ", thumbnail_dateiname = :thumbnail_dateiname";
            $params['thumbnail_dateiname'] = $data['thumbnail_dateiname'];
        }
        
        $sql .= " WHERE id = :id";
        
        return $this->db->execute($sql, $params);
    }
    
    /**
     * Werk löschen
     */
    public function delete($id) {
        // Erst Bilddateien löschen
        $werk = $this->getById($id);
        if ($werk) {
            $this->deleteFiles($werk);
        }
        
        $sql = "DELETE FROM werke WHERE id = :id";
        return $this->db->execute($sql, ['id' => $id]);
    }
    
    /**
     * Bild- und Thumbnail-Dateien löschen
     */
    private function deleteFiles($werk) {
        $uploadDir = __DIR__ . '/../uploads/';
        $thumbnailDir = __DIR__ . '/../uploads/thumbnails/';
        
        if (!empty($werk['bild_dateiname'])) {
            $bildPfad = $uploadDir . $werk['bild_dateiname'];
            if (file_exists($bildPfad)) {
                unlink($bildPfad);
            }
        }
        
        if (!empty($werk['thumbnail_dateiname'])) {
            $thumbnailPfad = $thumbnailDir . $werk['thumbnail_dateiname'];
            if (file_exists($thumbnailPfad)) {
                unlink($thumbnailPfad);
            }
        }
    }
    
    /**
     * Nach Technik filtern
     */
    public function getByTechnik($technik) {
        $sql = "SELECT * FROM werke 
                WHERE technik = :technik AND ist_veroeffentlicht = 1 
                ORDER BY jahr DESC";
        return $this->db->fetchAll($sql, ['technik' => $technik]);
    }
    
    /**
     * Alle verwendeten Techniken abrufen
     */
    public function getAllTechniken() {
        $sql = "SELECT DISTINCT technik FROM werke 
                WHERE ist_veroeffentlicht = 1 
                ORDER BY technik";
        return $this->db->fetchAll($sql);
    }
}
