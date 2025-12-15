-- Migration: Thumbnail-Pfade korrigieren
-- Falls Thumbnails fälschlicherweise ohne Unterordner gespeichert wurden

-- Alle Thumbnail-Dateinamen aktualisieren, die das Präfix "uploads/" haben
UPDATE werke 
SET thumbnail_dateiname = REPLACE(thumbnail_dateiname, 'uploads/', '')
WHERE thumbnail_dateiname LIKE 'uploads/%';

-- Alle Bild-Dateinamen bereinigen
UPDATE werke 
SET bild_dateiname = REPLACE(bild_dateiname, 'uploads/', '')
WHERE bild_dateiname LIKE 'uploads/%';

-- Überprüfen
SELECT id, titel, bild_dateiname, thumbnail_dateiname FROM werke;
