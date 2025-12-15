<?php
/**
 * Bild-Upload und Verarbeitungs-Klasse
 */

class ImageUploader {
    private $config;
    private $allowedTypes;
    private $maxFileSize;
    private $uploadDir;
    private $thumbnailDir;
    
    public function __construct() {
        $this->config = require __DIR__ . '/../config/config.php';
        $this->allowedTypes = $this->config['upload']['allowed_types'];
        $this->maxFileSize = $this->config['upload']['max_file_size'];
        $this->uploadDir = $this->config['upload']['upload_dir'];
        $this->thumbnailDir = $this->config['upload']['thumbnail_dir'];
        
        // Verzeichnisse erstellen, falls nicht vorhanden
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
        if (!is_dir($this->thumbnailDir)) {
            mkdir($this->thumbnailDir, 0755, true);
        }
    }
    
    /**
     * Bild hochladen und verarbeiten
     */
    public function upload($file) {
        // Validierung
        $validation = $this->validate($file);
        if ($validation !== true) {
            return ['success' => false, 'error' => $validation];
        }
        
        // Eindeutigen Dateinamen generieren
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = $this->generateUniqueFilename($extension);
        $thumbnailFilename = 'thumb_' . $filename;
        
        // Bildpfade
        $uploadPath = $this->uploadDir . $filename;
        $thumbnailPath = $this->thumbnailDir . $thumbnailFilename;
        
        // Originalbild hochladen
        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return ['success' => false, 'error' => 'Fehler beim Hochladen der Datei.'];
        }
        
        // Thumbnail erstellen
        $thumbnailCreated = $this->createThumbnail($uploadPath, $thumbnailPath);
        
        return [
            'success' => true,
            'filename' => $filename,
            'thumbnail' => $thumbnailCreated ? $thumbnailFilename : null
        ];
    }
    
    /**
     * Upload validieren
     */
    private function validate($file) {
        // Prüfen ob Datei existiert
        if (!isset($file['error']) || is_array($file['error'])) {
            return 'Ungültige Datei.';
        }
        
        // Fehlercode prüfen
        switch ($file['error']) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                return 'Datei ist zu groß.';
            case UPLOAD_ERR_NO_FILE:
                return 'Keine Datei hochgeladen.';
            default:
                return 'Upload-Fehler.';
        }
        
        // Dateigröße prüfen
        if ($file['size'] > $this->maxFileSize) {
            return 'Datei überschreitet die maximale Größe von ' . 
                   ($this->maxFileSize / 1048576) . ' MB.';
        }
        
        // MIME-Typ prüfen
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, $this->allowedTypes)) {
            return 'Ungültiger Dateityp. Nur JPG und PNG sind erlaubt.';
        }
        
        return true;
    }
    
    /**
     * Eindeutigen Dateinamen generieren
     */
    private function generateUniqueFilename($extension) {
        return uniqid('werk_', true) . '.' . $extension;
    }
    
    /**
     * Thumbnail erstellen
     */
    private function createThumbnail($sourcePath, $thumbnailPath) {
        try {
            $imageInfo = getimagesize($sourcePath);
            if ($imageInfo === false) {
                return false;
            }
            
            list($width, $height, $type) = $imageInfo;
            
            // Quellbild laden
            switch ($type) {
                case IMAGETYPE_JPEG:
                    $source = imagecreatefromjpeg($sourcePath);
                    break;
                case IMAGETYPE_PNG:
                    $source = imagecreatefrompng($sourcePath);
                    break;
                default:
                    return false;
            }
            
            if ($source === false) {
                return false;
            }
            
            // Thumbnail-Dimensionen berechnen (quadratisch, beschnitten)
            $thumbWidth = $this->config['upload']['thumbnail_width'];
            $thumbHeight = $this->config['upload']['thumbnail_height'];
            
            // Beschneiden auf quadratisches Format
            $size = min($width, $height);
            $x = ($width - $size) / 2;
            $y = ($height - $size) / 2;
            
            // Neues Bild erstellen
            $thumbnail = imagecreatetruecolor($thumbWidth, $thumbHeight);
            
            // Für PNG: Transparenz erhalten
            if ($type === IMAGETYPE_PNG) {
                imagealphablending($thumbnail, false);
                imagesavealpha($thumbnail, true);
            }
            
            // Bild kopieren und skalieren
            imagecopyresampled(
                $thumbnail, $source,
                0, 0, $x, $y,
                $thumbWidth, $thumbHeight, $size, $size
            );
            
            // Thumbnail speichern
            $saved = false;
            switch ($type) {
                case IMAGETYPE_JPEG:
                    $saved = imagejpeg($thumbnail, $thumbnailPath, 85);
                    break;
                case IMAGETYPE_PNG:
                    $saved = imagepng($thumbnail, $thumbnailPath, 8);
                    break;
            }
            
            // Speicher freigeben
            imagedestroy($source);
            imagedestroy($thumbnail);
            
            return $saved;
            
        } catch (Exception $e) {
            error_log("Thumbnail-Erstellung fehlgeschlagen: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Datei löschen
     */
    public function deleteFile($filename, $isThumbnail = false) {
        $dir = $isThumbnail ? $this->thumbnailDir : $this->uploadDir;
        $path = $dir . $filename;
        
        if (file_exists($path)) {
            return unlink($path);
        }
        
        return false;
    }
}
