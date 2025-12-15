-- Datenbank erstellen
CREATE DATABASE IF NOT EXISTS walter_strubing_galerie
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE walter_strubing_galerie;

-- Tabelle für Benutzer (Admin)
CREATE TABLE IF NOT EXISTS benutzer (
    id INT AUTO_INCREMENT PRIMARY KEY,
    benutzername VARCHAR(50) NOT NULL UNIQUE,
    passwort_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    erstellt_am TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    letzter_login TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabelle für Kunstwerke
CREATE TABLE IF NOT EXISTS werke (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titel VARCHAR(200) NOT NULL,
    jahr INT NOT NULL,
    technik VARCHAR(100) NOT NULL,
    breite DECIMAL(10,2) NOT NULL COMMENT 'Breite in cm',
    hoehe DECIMAL(10,2) NOT NULL COMMENT 'Höhe in cm',
    beschreibung TEXT,
    bild_dateiname VARCHAR(255) NOT NULL,
    thumbnail_dateiname VARCHAR(255),
    ist_veroeffentlicht BOOLEAN DEFAULT TRUE,
    sortierung INT DEFAULT 0,
    erstellt_am TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    aktualisiert_am TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_jahr (jahr),
    INDEX idx_technik (technik),
    INDEX idx_sortierung (sortierung)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Standard-Admin-Benutzer erstellen
-- Passwort: admin123 (bitte nach erstem Login ändern!)
-- Hash generiert mit: password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO benutzer (benutzername, passwort_hash, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@example.com');
