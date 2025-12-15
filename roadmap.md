## 🗺️ Roadmap: Digitale Galerie (HTML, CSS, JS, PHP/MySQL)

### Phase 1: Setup & Konzeption (Grundlagen legen)

| Status | Aufgabe | Details & Technologien |
| :---: | :--- | :--- |
| ☐ | **Projektumgebung aufsetzen** | Lokaler Server (XAMPP/MAMP/Laragon) installieren. |
| ☐ | **Datenbank erstellen** | MySQL-Datenbank für das Projekt anlegen. |
| ☐ | **Datenbankstruktur (Schema)** | Tabellen `werke` und `benutzer` definieren und anlegen. |
| ☐ | **Dateistruktur erstellen** | Ordner anlegen: `admin/`, `css/`, `js/`, `uploads/`, `includes/`. |
| ☐ | **Git-Repository initialisieren** | Projekt in Git einchecken (`git init`), um Versionen zu verwalten. |

---

### Phase 2: Backend & Verwaltung (Die Basis)

Dieser Abschnitt konzentriert sich auf die Sicherheit und das Content Management System (CMS).

#### 2.1 Datenbank-Verbindung & Sicherheit
| Status | Aufgabe | Details & Technologien |
| :---: | :--- | :--- |
| ☐ | **Datenbank-Klasse/Funktion** | PHP-Funktion zur sicheren Verbindung mit PDO (`db_connect.php`). |
| ☐ | **Login-Seite erstellen** | HTML-Formular für den Admin-Login (`admin/login.php`). |
| ☐ | **Sichere Authentifizierung** | PHP-Logik implementieren: `password_verify()`, Session-Start (`$_SESSION`). |
| ☐ | **Logout-Funktion** | Session zerstören und auf die Login-Seite umleiten. |
| ☐ | **Zugriffsschutz** | PHP-Check auf jeder Admin-Seite, um unautorisierten Zugriff zu verhindern. |

#### 2.2 CRUD für Gemälde
| Status | Aufgabe | Details & Technologien |
| :---: | :--- | :--- |
| ☐ | **Übersicht der Werke** | Admin-Seite (`admin/index.php`) mit Liste aller Werke aus der DB. |
| ☐ | **Werk hinzufügen (CREATE)** | Formular für alle Metadaten (Titel, Jahr, Technik, etc.). |
| ☐ | **Bild-Upload-Handling** | PHP-Logik für Upload (`$_FILES`), Validierung und Speicherung in `uploads/`. |
| ☐ | **Werk bearbeiten (UPDATE)** | Formular mit vorausgefüllten Daten des ausgewählten Werks. |
| ☐ | **Werk löschen (DELETE)** | Löscht den Datenbankeintrag **und** die zugehörige Bilddatei vom Server. |
| ☐ | **Formular-Validierung** | Serverseitige Checks (PHP) und clientseitige Checks (JS/HTML5). |

---

### Phase 3: Frontend & Präsentation (Die Galerie)

Dieser Abschnitt bildet die eigentliche Benutzeroberfläche für Besucher.

#### 3.1 Basis-Layout & Navigation
| Status | Aufgabe | Details & Technologien |
| :---: | :--- | :--- |
| ☐ | **HTML-Grundgerüst** | Alle notwendigen Seiten anlegen: `index.php`, `galerie.php`, `kuenstler.php`, `kontakt.php`. |
| ☐ | **Responsive Design (CSS)** | Mobile-First-Ansatz: Die Galerie muss auf Smartphones funktionieren. |
| ☐ | **Navigation erstellen** | Einfache, klare Menüstruktur (Über den Künstler, Galerie, Kontakt). |
| ☐ | **Typografie & Farbschema** | Ein sauberes, klares Design wählen, das die Kunst hervorhebt. |

#### 3.2 Galerie-Funktionalität
| Status | Aufgabe | Details & Technologien |
| :---: | :--- | :--- |
| ☐ | **Galerie-Ansicht implementieren** | PHP-Loop, um die Werke aus der DB abzurufen und als Grid darzustellen. |
| ☐ | **Bild-Optimierung** | PHP oder ein externer Dienst, um Thumbnails zu generieren (für schnelles Laden). |
| ☐ | **Lightbox-Funktionalität** | JavaScript verwenden, um beim Klick ein Bild in voller Größe anzuzeigen. |
| ☐ | **Filter/Sortierung (Optional)** | JS- oder PHP-Logik zum Filtern nach Jahr oder Technik. |

#### 3.3 Kontakt & Statische Seiten
| Status | Aufgabe | Details & Technologien |
| :---: | :--- | :--- |
| ☐ | **Künstler-Seite** | Inhalt über den Opa einfügen (Texte, ggf. Porträt). |
| ☐ | **Kontaktformular erstellen** | HTML-Formular für Besucher-Anfragen. |
| ☐ | **Formular-Versand-Logik** | PHP-Skript, das die Kontaktanfrage per E-Mail versendet (z.B. mit PHPMailer oder `mail()`). |
| ☐ | **Bestätigungsseite/Fehlermeldung** | Feedback nach dem Absenden des Formulars. |

---

### Phase 4: Deployment & Wartung (Live-Gang)

| Status | Aufgabe | Details & Technologien |
| :---: | :--- | :--- |
| ☐ | **Domain & Hosting** | Domain registrieren und geeigneten PHP/MySQL-Webhoster auswählen. |
| ☐ | **Code-Transfer** | Projektdateien auf den Webserver hochladen (via FTP/SFTP). |
| ☐ | **Datenbank-Import** | Lokale MySQL-Datenbank auf den Live-Server importieren. |
| ☐ | **Konfigurations-Anpassung** | `db_connect.php` mit den Live-Zugangsdaten aktualisieren. |
| ☐ | **Schluss-Test** | Alle Funktionen (Upload, Login, Kontaktformular, Responsiveness) auf dem Live-Server testen. |
| ☐ | **Backup-Strategie** | Planen, wie Code und Datenbank regelmäßig gesichert werden. |


---

## 🖼️ Empfohlenes Design-Schema: Der "Stille Rahmen"

### 1. Farbschema: Neutral & Kontrastreich

Wählen Sie eine Hauptfarbe und eine Akzentfarbe, die die Kunstwerke nicht dominieren.

| Farbe | Funktion | Empfohlener Wert | Details |
| :--- | :--- | :--- | :--- |
| **Hintergrund (Hauptfarbe)** | Maximale Leinwand für die Kunst. | **Reines Weiß** (`#FFFFFF`) oder **Sehr Dunkles Grau** (`#111111`) | **Empfehlung: Weiß.** Es bietet den besten Kontrast zu den satten Ölfarben und wirkt sauber und galerietypisch. |
| **Text** | Lesbarkeit. | Schwarz auf Weiß, oder Hellgrau auf Dunkel. | Verwenden Sie ein leichtes Off-Black (`#333333`) anstelle von reinem Schwarz (`#000000`) für längere Texte, um die Augen zu schonen. |
| **Akzentfarbe** | Interaktive Elemente (Links, Buttons). | Ein gedämpftes, elegantes Blau/Grün/Rot. | Wählen Sie einen Farbton, der **nicht** zu knallig ist (z.B. ein dunkles Waldgrün oder ein tiefes Bordeauxrot), um Eleganz zu vermitteln. |

### 2. Typografie: Klarheit & Eleganz

Wählen Sie Schriften, die professionell, leicht lesbar und zeitlos sind.

* **Überschriften (H1, H2):** Eine **klassische Serifenschrift** (z.B. *Playfair Display, Lora, Garamond*). Serifen vermitteln Tradition, Kunst und Eleganz, was gut zum realistischen Stil passt.
* **Fließtext (Body):** Eine **saubere, gut lesbare Sans-Serif** (z.B. *Lato, Open Sans, Roboto*). Diese sorgt für beste Lesbarkeit in Biografien und Werkbeschreibungen.
* **Größen:** Verwenden Sie großzügige Zeilenhöhen und klare Hierarchien. Die Schriftgröße für den Fließtext sollte auf Desktop nicht kleiner als **16px** sein.

### 3. Layout & Struktur: Minimalismus

Das Layout sollte die Kunst atmen lassen und den Blick des Betrachters führen.

#### A. Die Galerie-Übersicht (`galerie.php`):
* **Grid-Layout:** Ein responsives Raster (Grid) mit **gleich großen Kacheln** für die Thumbnails.
* **Viel Weißraum (oder Schwarzraum):** Zwischen den Bildern muss viel Abstand sein, damit die Werke nicht miteinander konkurrieren.
* **Hover-Effekt:** Beim Mouse-Over eines Bildes kann der Titel elegant eingeblendet werden (z.B. leicht transparentes Overlay).

#### B. Die Einzelansicht
* **Maximaler Fokus:** Das Gemälde sollte auf dem Bildschirm so groß wie möglich sein, ohne dass der Benutzer zu viel scrollen muss.
* **Seitliche Informationen:** Die Metadaten (Titel, Jahr, Technik, Größe) werden **rechts oder links neben dem Bild** platziert, nicht darunter oder darüber. Das schafft eine klare Trennung zwischen Bild und Text.
* **Light-Box:** Beim Klick auf das Bild sollte eine Vollbild-Ansicht (Lightbox) ohne Navigation und Ablenkungen erscheinen, damit man die Pinselstriche sehen kann.

### 4. Umgang mit verschiedenen Formaten (Porträt vs. Landschaft)

Da Sie Porträts (Hochformat) und Landschaften (Querformat) haben, sollten Sie auf folgende Punkte achten:

| Format | Problem | Lösung im Layout |
| :--- | :--- | :--- |
| **Verschiedene Seitenverhältnisse** | Thumbnails haben unterschiedliche Formen und lassen das Grid unordentlich wirken. | **Quadratische Kacheln:** Beschneiden Sie Thumbnails auf eine quadratische Form (CSS: `object-fit: cover;`). In der Einzelansicht wird das Originalformat dann wieder gezeigt. |
| **Blickfluss** | Der Wechsel zwischen Hoch- und Querformat in einer Galerie kann abrupt sein. | **Einheitliche Abstände** (Gut durchdachte CSS-`margin` oder `gap` im Grid) gewährleisten, dass das Auge eine klare Linie zwischen den Kunstwerken zieht. |

---

## 🎨 Zusammenfassend: Stilistische Wahl

Ihr Opa malt realistisch. Wählen Sie daher einen **klassischen und zeitlosen** Design-Ansatz. Vermeiden Sie:
* Überflüssige Animationen
* Knallige, unpassende Farben
* Moderne, aggressive Schriftarten

**Der Code sollte schnell und das Design unsichtbar sein, um die Kunst zu zelebrieren.**

Möchten Sie als Nächstes mit der **CSS-Struktur** (z.B. dem Grid-Layout für die Galerie) beginnen oder soll ich Ihnen ein **Grundgerüst für die Datenbank-Verbindung** in PHP zur Verfügung stellen?