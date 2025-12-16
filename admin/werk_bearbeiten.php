<?php
/**
 * Werk erstellen/bearbeiten
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/Werk.php';
require_once __DIR__ . '/../includes/ImageUploader.php';

$auth = new Auth();
$auth->requireLogin();

$werkModel = new Werk();
$uploader = new ImageUploader();

$isEdit = isset($_GET['id']);
$werk = null;
$errors = [];
$success = false;

if ($isEdit) {
    $werk = $werkModel->getById($_GET['id']);
    if (!$werk) {
        header('Location: ./index.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF-Token validieren
    if (!$auth->validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Ungültige Anfrage.';
    } else {
        // Formular-Daten validieren
        $data = [
            'titel' => trim($_POST['titel'] ?? ''),
            'jahr' => intval($_POST['jahr'] ?? 0),
            'technik' => trim($_POST['technik'] ?? ''),
            'breite' => floatval($_POST['breite'] ?? 0),
            'hoehe' => floatval($_POST['hoehe'] ?? 0),
            'beschreibung' => trim($_POST['beschreibung'] ?? ''),
            'ist_veroeffentlicht' => isset($_POST['ist_veroeffentlicht']) ? 1 : 0,
            'sortierung' => intval($_POST['sortierung'] ?? 0)
        ];
        
        // Validierung
        if (empty($data['titel'])) {
            $errors[] = 'Titel ist erforderlich.';
        }
        if ($data['jahr'] < 1900 || $data['jahr'] > date('Y')) {
            $errors[] = 'Ungültiges Jahr.';
        }
        if (empty($data['technik'])) {
            $errors[] = 'Technik ist erforderlich.';
        }
        if ($data['breite'] <= 0 || $data['hoehe'] <= 0) {
            $errors[] = 'Ungültige Maße.';
        }
        
        // Bild-Upload verarbeiten (nur wenn neue Datei hochgeladen)
        if (!empty($_FILES['bild']['name'])) {
            $uploadResult = $uploader->upload($_FILES['bild']);
            if ($uploadResult['success']) {
                $data['bild_dateiname'] = $uploadResult['filename'];
                $data['thumbnail_dateiname'] = $uploadResult['thumbnail'];
                
                // Bei Update: Alte Dateien löschen
                if ($isEdit && !empty($werk['bild_dateiname'])) {
                    $uploader->deleteFile($werk['bild_dateiname']);
                    if (!empty($werk['thumbnail_dateiname'])) {
                        $uploader->deleteFile($werk['thumbnail_dateiname'], true);
                    }
                }
            } else {
                $errors[] = $uploadResult['error'];
            }
        } elseif (!$isEdit) {
            $errors[] = 'Bitte laden Sie ein Bild hoch.';
        }
        
        // Speichern, wenn keine Fehler
        if (empty($errors)) {
            try {
                if ($isEdit) {
                    $werkModel->update($werk['id'], $data);
                    $success = 'updated';
                } else {
                    $werkModel->create($data);
                    $success = 'created';
                }
                
                header('Location: index.php?success=' . $success);
                exit;
            } catch (Exception $e) {
                $errors[] = 'Fehler beim Speichern: ' . $e->getMessage();
            }
        }
    }
}

$pageTitle = $isEdit ? 'Werk bearbeiten' : 'Neues Werk hinzufügen';
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Admin</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <h1><?php echo $pageTitle; ?></h1>
            <a href="index.php" class="btn btn-secondary">← Zurück zur Übersicht</a>
        </div>
        
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data" class="form-horizontal">
            <input type="hidden" name="csrf_token" value="<?php echo $auth->generateCsrfToken(); ?>">
            
            <div class="form-row">
                <div class="form-group col-8">
                    <label for="titel">Titel *</label>
                    <input 
                        type="text" 
                        id="titel" 
                        name="titel" 
                        required
                        value="<?php echo htmlspecialchars($werk['titel'] ?? $_POST['titel'] ?? ''); ?>"
                    >
                </div>
                
                <div class="form-group col-4">
                    <label for="jahr">Jahr *</label>
                    <input 
                        type="number" 
                        id="jahr" 
                        name="jahr" 
                        required
                        min="1900" 
                        max="<?php echo date('Y'); ?>"
                        value="<?php echo htmlspecialchars($werk['jahr'] ?? $_POST['jahr'] ?? date('Y')); ?>"
                    >
                </div>
            </div>
            
            <div class="form-group">
                <label for="technik">Technik *</label>
                <input 
                    type="text" 
                    id="technik" 
                    name="technik" 
                    required
                    placeholder="z.B. Öl auf Leinwand"
                    value="<?php echo htmlspecialchars($werk['technik'] ?? $_POST['technik'] ?? ''); ?>"
                >
            </div>
            
            <div class="form-row">
                <div class="form-group col-6">
                    <label for="breite">Breite (cm) *</label>
                    <input 
                        type="number" 
                        id="breite" 
                        name="breite" 
                        required
                        step="0.01"
                        min="0.01"
                        value="<?php echo htmlspecialchars($werk['breite'] ?? $_POST['breite'] ?? ''); ?>"
                    >
                </div>
                
                <div class="form-group col-6">
                    <label for="hoehe">Höhe (cm) *</label>
                    <input 
                        type="number" 
                        id="hoehe" 
                        name="hoehe" 
                        required
                        step="0.01"
                        min="0.01"
                        value="<?php echo htmlspecialchars($werk['hoehe'] ?? $_POST['hoehe'] ?? ''); ?>"
                    >
                </div>
            </div>
            
            <div class="form-group">
                <label for="beschreibung">Beschreibung</label>
                <textarea 
                    id="beschreibung" 
                    name="beschreibung" 
                    rows="5"
                ><?php echo htmlspecialchars($werk['beschreibung'] ?? $_POST['beschreibung'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="bild">Bild <?php echo $isEdit ? '' : '*'; ?></label>
                <?php if ($isEdit && !empty($werk['bild_dateiname'])): ?>
                    <div class="current-image">
                        <img 
                            src="../uploads/thumbnails/<?php echo htmlspecialchars($werk['thumbnail_dateiname']); ?>" 
                            alt="Aktuelles Bild"
                        >
                        <p>Aktuelles Bild. Laden Sie ein neues Bild hoch, um es zu ersetzen.</p>
                    </div>
                <?php endif; ?>
                <input 
                    type="file" 
                    id="bild" 
                    name="bild" 
                    accept="image/jpeg,image/png"
                    <?php echo $isEdit ? '' : 'required'; ?>
                >
                <small>Erlaubte Formate: JPG, PNG. Max. 5 MB.</small>
            </div>
            
            <div class="form-row">
                <div class="form-group col-6">
                    <label for="sortierung">Sortierung</label>
                    <input 
                        type="number" 
                        id="sortierung" 
                        name="sortierung"
                        value="<?php echo htmlspecialchars($werk['sortierung'] ?? $_POST['sortierung'] ?? 0); ?>"
                    >
                    <small>Höhere Zahlen erscheinen weiter oben.</small>
                </div>
                
                <div class="form-group col-6">
                    <label class="checkbox-label">
                        <input 
                            type="checkbox" 
                            name="ist_veroeffentlicht" 
                            value="1"
                            <?php echo ($werk['ist_veroeffentlicht'] ?? $_POST['ist_veroeffentlicht'] ?? 1) ? 'checked' : ''; ?>
                        >
                        Veröffentlicht
                    </label>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <?php echo $isEdit ? 'Werk aktualisieren' : 'Werk erstellen'; ?>
                </button>
                <a href="index.php" class="btn btn-secondary">Abbrechen</a>
            </div>
        </form>
    </div>
</body>
</html>
