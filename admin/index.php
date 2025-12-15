<?php
/**
 * Admin-Dashboard - Übersicht aller Werke
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/Werk.php';

$auth = new Auth();
$auth->requireLogin();

$werkModel = new Werk();
$werke = $werkModel->getAll();

$pageTitle = 'Werke verwalten';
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
            <a href="werk_bearbeiten.php" class="btn btn-primary">+ Neues Werk hinzufügen</a>
        </div>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php
                switch ($_GET['success']) {
                    case 'created':
                        echo 'Werk erfolgreich erstellt.';
                        break;
                    case 'updated':
                        echo 'Werk erfolgreich aktualisiert.';
                        break;
                    case 'deleted':
                        echo 'Werk erfolgreich gelöscht.';
                        break;
                }
                ?>
            </div>
        <?php endif; ?>
        
        <?php if (empty($werke)): ?>
            <div class="empty-state">
                <p>Noch keine Werke vorhanden.</p>
                <a href="werk_bearbeiten.php" class="btn btn-primary">Erstes Werk hinzufügen</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Vorschau</th>
                            <th>Titel</th>
                            <th>Jahr</th>
                            <th>Technik</th>
                            <th>Größe (cm)</th>
                            <th>Status</th>
                            <th>Aktionen</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($werke as $werk): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($werk['thumbnail_dateiname'])): ?>
                                        <img 
                                            src="../uploads/thumbnails/<?php echo htmlspecialchars($werk['thumbnail_dateiname']); ?>" 
                                            alt="<?php echo htmlspecialchars($werk['titel']); ?>"
                                            class="thumbnail-small"
                                        >
                                    <?php else: ?>
                                        <div class="no-image">Kein Bild</div>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($werk['titel']); ?></td>
                                <td><?php echo htmlspecialchars($werk['jahr']); ?></td>
                                <td><?php echo htmlspecialchars($werk['technik']); ?></td>
                                <td><?php echo number_format($werk['breite'], 0) . ' × ' . number_format($werk['hoehe'], 0); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $werk['ist_veroeffentlicht'] ? 'status-published' : 'status-draft'; ?>">
                                        <?php echo $werk['ist_veroeffentlicht'] ? 'Veröffentlicht' : 'Entwurf'; ?>
                                    </span>
                                </td>
                                <td class="actions">
                                    <a href="werk_bearbeiten.php?id=<?php echo $werk['id']; ?>" class="btn btn-small">Bearbeiten</a>
                                    <a 
                                        href="werk_loeschen.php?id=<?php echo $werk['id']; ?>" 
                                        class="btn btn-small btn-danger"
                                        onclick="return confirm('Möchten Sie dieses Werk wirklich löschen?');"
                                    >Löschen</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
