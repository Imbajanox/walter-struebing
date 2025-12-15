<?php
/**
 * Debug-Skript: Zeigt Datenbank-Inhalte
 */

require_once __DIR__ . '/../config/database.php';

$db = Database::getInstance();
$werke = $db->fetchAll("SELECT id, titel, bild_dateiname, thumbnail_dateiname FROM werke");

echo "<pre>";
echo "=== Werke in der Datenbank ===\n\n";
foreach ($werke as $werk) {
    echo "ID: {$werk['id']}\n";
    echo "Titel: {$werk['titel']}\n";
    echo "Bild: {$werk['bild_dateiname']}\n";
    echo "Thumbnail: {$werk['thumbnail_dateiname']}\n";
    
    // Pfade prüfen
    $bildPath = __DIR__ . '/../uploads/' . $werk['bild_dateiname'];
    $thumbPath = __DIR__ . '/../uploads/thumbnails/' . $werk['thumbnail_dateiname'];
    
    echo "Bild existiert: " . (file_exists($bildPath) ? 'JA' : 'NEIN') . " ({$bildPath})\n";
    echo "Thumbnail existiert: " . (file_exists($thumbPath) ? 'JA' : 'NEIN') . " ({$thumbPath})\n";
    echo "\n" . str_repeat('-', 80) . "\n\n";
}
echo "</pre>";
