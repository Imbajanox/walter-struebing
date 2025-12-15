# Walter Strübing - Digitale Galerie

Eine elegante, responsive Web-Galerie für realistische Ölgemälde mit Content Management System.

## Features

- 🎨 **Galerie-Ansicht** mit responsivem Grid-Layout
- 🖼️ **Lightbox-Funktionalität** für Vollbildansichten
- 🔐 **Admin-Panel** zum Verwalten der Kunstwerke
- 📤 **Bild-Upload** mit automatischer Thumbnail-Erstellung
- 📱 **Responsive Design** für alle Geräte
- 🎭 **"Stille Rahmen" Design** - minimalistisch und elegant
- ✉️ **Kontaktformular** mit E-Mail-Versand

## Technologie-Stack

- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Backend:** PHP 7.4+
- **Datenbank:** MySQL 5.7+ / MariaDB 10.3+
- **Server:** Apache (XAMPP/WAMP/LAMP)

## Installation

### 1. Voraussetzungen

- Lokaler Webserver (XAMPP, WAMP, Laragon oder ähnlich)
- PHP 7.4 oder höher
- MySQL/MariaDB
- GD-Extension für PHP (für Bildverarbeitung)

### 2. Projekt einrichten

1. Repository in das Webserver-Verzeichnis klonen oder entpacken
2. Datenbank erstellen:
   ```sql
   mysql -u root -p < config/database.sql
   ```
   Oder manuell in phpMyAdmin importieren

3. Konfigurationsdatei anpassen:
   - `config/config.example.php` zu `config/config.php` kopieren
   - Datenbankzugangsdaten anpassen
   - E-Mail-Einstellungen konfigurieren

### 3. Verzeichnis-Berechtigungen

Stellen Sie sicher, dass folgende Verzeichnisse beschreibbar sind:
```
chmod 755 uploads/
chmod 755 uploads/thumbnails/
```

### 4. Standard-Login

Nach der Installation können Sie sich mit folgenden Zugangsdaten anmelden:

- **URL:** `http://localhost/walter-strübing/admin/login.php`
- **Benutzername:** `admin`
- **Passwort:** `admin123`

⚠️ **Wichtig:** Ändern Sie das Passwort nach dem ersten Login!

### 5. Saubere URLs (Clean URLs)

Das Projekt verwendet `.htaccess` für saubere URLs ohne `.php`-Endungen:

- **Lokal (WAMP):** Verwenden Sie die `.htaccess` (bereits konfiguriert für `/walter-strübing/`)
- **Live-Server:** Kopieren Sie `.htaccess.production` zu `.htaccess` auf dem Server

**URLs:**
- `http://localhost/walter-strübing/` → Startseite
- `http://localhost/walter-strübing/galerie` → Galerie
- `http://localhost/walter-strübing/werk/1` → Werk mit ID 1
- `http://localhost/walter-strübing/kuenstler` → Künstler-Seite
- `http://localhost/walter-strübing/kontakt` → Kontakt

**Wichtig:** Stellen Sie sicher, dass `mod_rewrite` in Apache aktiviert ist.

## Projektstruktur

```
walter-strübing/
├── admin/                  # Admin-Panel
│   ├── includes/          # Admin-Header
│   ├── index.php          # Werke-Übersicht
│   ├── login.php          # Login-Seite
│   ├── logout.php         # Logout
│   ├── werk_bearbeiten.php # Werk erstellen/bearbeiten
│   └── werk_loeschen.php  # Werk löschen
├── config/                # Konfiguration
│   ├── config.php         # Hauptkonfiguration (nicht in Git)
│   ├── config.example.php # Konfig-Vorlage
│   ├── database.php       # Datenbank-Klasse
│   └── database.sql       # SQL-Schema
├── css/                   # Stylesheets
│   ├── admin.css          # Admin-Panel Styles
│   └── style.css          # Frontend Styles
├── includes/              # PHP-Includes
│   ├── Auth.php           # Authentifizierung
│   ├── ImageUploader.php  # Bild-Upload-Klasse
│   ├── Werk.php           # Werk-Model
│   ├── header.php         # Frontend-Header
│   └── footer.php         # Frontend-Footer
├── js/                    # JavaScript
│   └── lightbox.js        # Lightbox-Funktionalität
├── uploads/               # Hochgeladene Bilder
│   └── thumbnails/        # Generierte Thumbnails
├── galerie.php            # Galerie-Seite
├── index.php              # Startseite
├── kontakt.php            # Kontakt-Seite
├── kuenstler.php          # Künstler-Seite
├── werk.php               # Einzelansicht eines Werks
└── README.md              # Diese Datei
```

## Verwendung

### Admin-Bereich

1. **Werk hinzufügen:**
   - In den Admin-Bereich einloggen
   - "Neues Werk hinzufügen" klicken
   - Formular ausfüllen und Bild hochladen
   - Speichern

2. **Werk bearbeiten:**
   - In der Übersicht auf "Bearbeiten" klicken
   - Änderungen vornehmen
   - Optional neues Bild hochladen
   - Speichern

3. **Werk löschen:**
   - In der Übersicht auf "Löschen" klicken
   - Bestätigen

### Frontend

- **Startseite:** Zeigt die neuesten 6 Werke
- **Galerie:** Alle veröffentlichten Werke im Grid
- **Filterung:** Nach Technik filtern (wenn mehrere vorhanden)
- **Lightbox:** Klick auf Bilder für Vollbildansicht
- **Einzelansicht:** Detaillierte Informationen zu jedem Werk

## Design-Philosophie

Das Design folgt dem "Stille Rahmen"-Konzept:

- **Minimalistisch:** Viel Weißraum, keine überflüssigen Elemente
- **Elegant:** Serifenschrift für Überschriften, klare Sans-Serif für Text
- **Zeitlos:** Neutrale Farbpalette (Weiß, Off-Black, gedämpftes Braun)
- **Kunst im Fokus:** Das Design tritt zurück, die Kunstwerke stehen im Mittelpunkt

## Sicherheit

- Passwörter werden mit `password_hash()` gesichert
- PDO mit Prepared Statements gegen SQL-Injection
- CSRF-Token-Schutz bei Formularen
- Session-Management mit Timeout
- File-Upload-Validierung

## Deployment

Für den Live-Gang:

1. Code auf den Webserver hochladen (FTP/SFTP)
2. **`.htaccess` aktualisieren:**
   ```bash
   cp .htaccess.production .htaccess
   ```
   Dies ändert `RewriteBase` von `/walter-strübing/` zu `/`
3. Datenbank auf Live-Server importieren
4. `config/config.php` mit Live-Zugangsdaten anpassen
5. URL in der Konfiguration aktualisieren
6. SSL-Zertifikat einrichten (empfohlen)
7. `mod_rewrite` aktivieren (falls nicht aktiv)

## Support & Wartung

- Regelmäßige Backups von Datenbank und `uploads/`
- PHP und MySQL aktuell halten
- Bei Problemen Logs prüfen: PHP-Error-Log

## Lizenz

Dieses Projekt wurde für die private Nutzung erstellt.

## Autor

Entwickelt für die Walter Strübing Galerie
