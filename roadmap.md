## 🗺️ Roadmap: Digitale Galerie (HTML, CSS, JS, PHP/MySQL)

### ✅ Phase 1: Setup & Konzeption (ABGESCHLOSSEN)

| Status | Aufgabe | Details & Technologien |
| :---: | :--- | :--- |
| ✅ | **Projektumgebung aufsetzen** | Lokaler Server (WAMP) installiert und konfiguriert. |
| ✅ | **Datenbank erstellen** | MySQL-Datenbank `walter_strubing_galerie` angelegt. |
| ✅ | **Datenbankstruktur (Schema)** | Tabellen `werke` und `benutzer` definiert und erstellt (`config/database.sql`). |
| ✅ | **Dateistruktur erstellen** | Ordner angelegt: `admin/`, `css/`, `js/`, `uploads/`, `includes/`, `config/`, `assets/`. |
| ✅ | **Git-Repository initialisieren** | Projekt in Git eingecheckt mit `.gitignore` für sensible Daten. |

---

### ✅ Phase 2: Backend & Verwaltung (ABGESCHLOSSEN)

Sicherheit und Content Management System vollständig implementiert.

#### 2.1 Datenbank-Verbindung & Sicherheit
| Status | Aufgabe | Details & Technologien |
| :---: | :--- | :--- |
| ✅ | **Datenbank-Klasse/Funktion** | PDO-basierte Singleton-Klasse mit Prepared Statements (`config/database.php`). |
| ✅ | **Login-Seite erstellen** | Responsive HTML-Formular für Admin-Login (`admin/login.php`). |
| ✅ | **Sichere Authentifizierung** | Session-Management mit `password_hash()` und `password_verify()` (`includes/Auth.php`). |
| ✅ | **Logout-Funktion** | Session-Zerstörung und sichere Umleitung (`admin/logout.php`). |
| ✅ | **Zugriffsschutz** | CSRF-Token-Schutz und Session-Timeout auf allen Admin-Seiten. |

#### 2.2 CRUD für Gemälde
| Status | Aufgabe | Details & Technologien |
| :---: | :--- | :--- |
| ✅ | **Übersicht der Werke** | Admin-Dashboard mit tabellarischer Liste aller Werke (`admin/index.php`). |
| ✅ | **Werk hinzufügen (CREATE)** | Vollständiges Formular für alle Metadaten (`admin/werk_bearbeiten.php`). |
| ✅ | **Bild-Upload-Handling** | Upload mit Validierung, automatischer Thumbnail-Generierung (`includes/ImageUploader.php`). |
| ✅ | **Werk bearbeiten (UPDATE)** | Edit-Formular mit vorausgefüllten Daten und optionalem Bild-Ersatz. |
| ✅ | **Werk löschen (DELETE)** | Löscht DB-Eintrag und alle zugehörigen Dateien (`admin/werk_loeschen.php`). |
| ✅ | **Formular-Validierung** | Server- und clientseitige Validierung mit detailliertem Fehler-Feedback. |

---

### ✅ Phase 3: Frontend & Präsentation (ABGESCHLOSSEN)

Benutzeroberfläche mit "Stille Rahmen" Design vollständig umgesetzt.

#### 3.1 Basis-Layout & Navigation
| Status | Aufgabe | Details & Technologien |
| :---: | :--- | :--- |
| ✅ | **HTML-Grundgerüst** | Alle Seiten erstellt: `index.php`, `galerie.php`, `werk.php`, `kuenstler.php`, `kontakt.php`. |
| ✅ | **Responsive Design (CSS)** | Mobile-First CSS mit Grid-Layout und Breakpoints (`css/style.css`). |
| ✅ | **Navigation erstellen** | Klare Header-Navigation mit Active-States (`includes/header.php`). |
| ✅ | **Typografie & Farbschema** | Playfair Display + Lato, neutrales Farbschema (Weiß, Off-Black, Braun-Akzent). |

#### 3.2 Galerie-Funktionalität
| Status | Aufgabe | Details & Technologien |
| :---: | :--- | :--- |
| ✅ | **Galerie-Ansicht implementieren** | Responsives Grid-Layout mit Hover-Overlays (`galerie.php`). |
| ✅ | **Bild-Optimierung** | Automatische Thumbnail-Generierung (400×400px, quadratisch beschnitten). |
| ✅ | **Lightbox-Funktionalität** | JavaScript Lightbox mit ESC-Taste und Klick-außerhalb (`js/lightbox.js`). |
| ✅ | **Filter/Sortierung** | Filterung nach Technik, Sortierung nach Jahr und Custom-Sortierung. |

#### 3.3 Kontakt & Statische Seiten
| Status | Aufgabe | Details & Technologien |
| :---: | :--- | :--- |
| ✅ | **Künstler-Seite** | Biografische Seite mit Grid-Layout für Porträt und Text (`kuenstler.php`). |
| ✅ | **Kontaktformular erstellen** | Validiertes HTML-Formular mit serverseitiger Verarbeitung (`kontakt.php`). |
| ✅ | **Formular-Versand-Logik** | PHP `mail()`-Integration mit Spam-Schutz und Validierung. |
| ✅ | **Bestätigungsseite/Fehlermeldung** | Inline-Feedback nach Formular-Absenden mit Erfolgs-/Fehlermeldungen. |

---

### Phase 4: Deployment & Wartung

| Status | Aufgabe | Details & Technologien |
| :---: | :--- | :--- |
| ☐ | **Domain & Hosting** | Domain registrieren und geeigneten PHP/MySQL-Webhoster auswählen. |
| ☐ | **Code-Transfer** | Projektdateien auf den Webserver hochladen (via FTP/SFTP). |
| ☐ | **Datenbank-Import** | Lokale MySQL-Datenbank auf den Live-Server importieren. |
| ☐ | **Konfigurations-Anpassung** | `config/config.php` mit den Live-Zugangsdaten aktualisieren. |
| ☐ | **SSL-Zertifikat** | HTTPS einrichten (Let's Encrypt) und Session-Cookies auf `secure` setzen. |
| ☐ | **Schluss-Test** | Alle Funktionen (Upload, Login, Kontaktformular, Responsiveness) testen. |
| ☐ | **Backup-Strategie** | Automatische Backups für Datenbank und `uploads/` einrichten. |
| ☐ | **Performance-Optimierung** | Gzip-Kompression, Browser-Caching, CDN für Fonts aktivieren. |

---

### Phase 5: Erweiterte Features (GEPLANT)

#### 5.1 Erweiterte Galerie-Features
| Status | Aufgabe | Details & Technologien |
| :---: | :--- | :--- |
| ☐ | **Mehrsprachigkeit** | Deutsch/Englisch mit Session-basiertem Sprach-Switch (i18n). |
| ☐ | **Kategorien/Serien** | Werke in thematische Serien gruppieren (z.B. "Porträts", "Landschaften"). |
| ☐ | **Slideshow-Modus** | Automatische Galerie-Diashow mit konfigurierbarer Geschwindigkeit. |
| ☐ | **Zufälliges Werk anzeigen** | "Werk des Tages" auf der Startseite mit Rotation. |
| ☐ | **Social Sharing** | Open Graph Meta-Tags für schöne Facebook/Twitter Previews. |
| ☐ | **Werk-Permalink mit Slug** | SEO-freundliche URLs wie `/galerie/sonnenuntergang-am-meer`. |

#### 5.2 Erweiterte Admin-Features
| Status | Aufgabe | Details & Technologien |
| :---: | :--- | :--- |
| ☐ | **Bulk-Upload** | Mehrere Bilder gleichzeitig hochladen mit Drag & Drop. |
| ☐ | **Bildbearbeitung** | Einfache Crop/Rotate-Funktionen direkt im Admin. |
| ☐ | **Werk-Duplikation** | "Als Vorlage verwenden"-Button zum schnellen Erstellen ähnlicher Werke. |
| ☐ | **Aktivitätslog** | Tracking aller Admin-Aktionen (Wer hat was wann geändert?). |
| ☐ | **Datei-Manager** | Übersicht aller hochgeladenen Bilder mit Nutzungsinfo. |
| ☐ | **Statistiken/Analytics** | Dashboard mit Anzahl Werke, Speicherplatz, beliebte Werke. |

#### 5.3 Besucher-Interaktion
| Status | Aufgabe | Details & Technologien |
| :---: | :--- | :--- |
| ☐ | **Kommentar-Funktion** | Moderierte Kommentare zu einzelnen Werken. |
| ☐ | **Favoriten/Merkliste** | Besucher können Werke per Cookie/LocalStorage markieren. |
| ☐ | **Werk-Vergleich** | Zwei Werke nebeneinander anzeigen und vergleichen. |
| ☐ | **Zoom-Funktion** | Deep-Zoom für ultra-hochauflösende Bilder (z.B. mit OpenSeadragon). |
| ☐ | **Verkauf/Anfrage** | "Kaufinteresse anmelden"-Button bei Werken (Lead-Generierung). |
| ☐ | **Newsletter-Anmeldung** | E-Mail-Sammlung für Updates zu neuen Werken. |

#### 5.4 SEO & Marketing
| Status | Aufgabe | Details & Technologien |
| :---: | :--- | :--- |
| ☐ | **XML-Sitemap** | Automatisch generierte Sitemap für Suchmaschinen. |
| ☐ | **Strukturierte Daten** | Schema.org Markup für Kunstwerke (ArtWork, CreativeWork). |
| ☐ | **Blog/News-Sektion** | Einfaches CMS für Artikel über den Künstler/Ausstellungen. |
| ☐ | **Google Analytics** | Tracking-Integration (DSGVO-konform mit Cookie-Banner). |
| ☐ | **Meta-Beschreibungen** | Individuell anpassbare SEO-Texte pro Werk/Seite. |

#### 5.5 Technische Verbesserungen
| Status | Aufgabe | Details & Technologien |
| :---: | :--- | :--- |
| ☐ | **API-Endpunkte** | REST-API für externe Zugriffe (z.B. Mobile-App). |
| ☐ | **Wasserzeichen** | Automatisches Wasserzeichen auf hochgeladene Bilder. |
| ☐ | **WebP-Konvertierung** | Moderne Bildformate für bessere Performance. |
| ☐ | **Lazy Loading** | Bilder werden erst beim Scrollen geladen. |
| ☐ | **Progressive Web App** | PWA-Features (Offline-Modus, Install-Prompt). |
| ☐ | **Zwei-Faktor-Authentifizierung** | TOTP-basierte 2FA für Admin-Login. |
| ☐ | **Automatische Backups** | Cronjob für regelmäßige DB- und File-Backups. |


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