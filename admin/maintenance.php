<?php
/**
 * Wartungs-Skript: Überprüft und repariert Dateipfade in der Datenbank
 * Ausführen über: php maintenance.php
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/Werk.php';

echo "=== Wartungs-Skript gestartet ===\n\n";

$db = Database::getInstance();
$werkModel = new Werk();

// Alle Werke abrufen
$werke = $werkModel->getAll();

echo "Gefundene Werke: " . count($werke) . "\n\n";

$fixed = 0;
$errors = 0;

foreach ($werke as $werk) {
    $needsUpdate = false;
    $updates = [];
    
    // Bild-Dateiname prüfen
    if (!empty($werk['bild_dateiname'])) {
        $originalBild = $werk['bild_dateiname'];
        $cleanedBild = str_replace(['uploads/', 'thumbnails/'], '', $originalBild);
        
        if ($originalBild !== $cleanedBild) {
            $updates['bild_dateiname'] = $cleanedBild;
            $needsUpdate = true;
            echo "Werk #{$werk['id']} - Bild-Pfad korrigiert: {$originalBild} -> {$cleanedBild}\n";
        }
        
        // Prüfen ob Datei existiert
        $bildPath = __DIR__ . '/../uploads/' . $cleanedBild;
        if (!file_exists($bildPath)) {
            echo "  ⚠️  WARNUNG: Bild nicht gefunden: {$bildPath}\n";
            $errors++;
        }
    }
    
    // Thumbnail-Dateiname prüfen
    if (!empty($werk['thumbnail_dateiname'])) {
        $originalThumb = $werk['thumbnail_dateiname'];
        $cleanedThumb = str_replace(['uploads/', 'thumbnails/'], '', $originalThumb);
        
        if ($originalThumb !== $cleanedThumb) {
            $updates['thumbnail_dateiname'] = $cleanedThumb;
            $needsUpdate = true;
            echo "Werk #{$werk['id']} - Thumbnail-Pfad korrigiert: {$originalThumb} -> {$cleanedThumb}\n";
        }
        
        // Prüfen ob Thumbnail existiert
        $thumbPath = __DIR__ . '/../uploads/thumbnails/' . $cleanedThumb;
        if (!file_exists($thumbPath)) {
            echo "  ⚠️  WARNUNG: Thumbnail nicht gefunden: {$thumbPath}\n";
            $errors++;
        }
    }
    
    // Update durchführen wenn nötig
    if ($needsUpdate) {
        try {
            $sql = "UPDATE werke SET ";
            $params = ['id' => $werk['id']];
            $setClauses = [];
            
            foreach ($updates as $field => $value) {
                $setClauses[] = "{$field} = :{$field}";
                $params[$field] = $value;
            }
            
            $sql .= implode(', ', $setClauses) . " WHERE id = :id";
            $db->execute($sql, $params);
            
            $fixed++;
            echo "  ✓ Aktualisiert\n";
        } catch (Exception $e) {
            echo "  ✗ Fehler beim Aktualisieren: " . $e->getMessage() . "\n";
            $errors++;
        }
    }
    
    echo "\n";
}

echo "=== Wartung abgeschlossen ===\n";
echo "Korrigierte Einträge: {$fixed}\n";
echo "Fehler/Warnungen: {$errors}\n";
