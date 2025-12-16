<?php
/**
 * Einzelansicht eines Werks
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/Werk.php';

$werkModel = new Werk();

$werk_id = $_GET['id'] ?? null;

if (!$werk_id) {
    header('Location: ' . base_url('galerie'));
    exit;
}

$werk = $werkModel->getById($werk_id);

if (!$werk || !$werk['ist_veroeffentlicht']) {
    header('Location: ' . base_url('galerie'));
    exit;
}

$pageTitle = htmlspecialchars($werk['titel']) . ' - Walter Strübing';

include 'includes/header.php';
?>

<main class="content-wrapper">
    <div class="container">
        <div class="werk-detail">
            <div class="werk-image-container">
                <?php if (!empty($werk['bild_dateiname'])): ?>
                    <img 
                        src="uploads/<?php echo htmlspecialchars($werk['bild_dateiname']); ?>" 
                        alt="<?php echo htmlspecialchars($werk['titel']); ?>"
                        class="werk-image-main"
                        id="werk-image"
                    >
                <?php endif; ?>
            </div>
            
            <div class="werk-info">
                <h1><?php echo htmlspecialchars($werk['titel']); ?></h1>
                
                <ul class="werk-meta-list">
                    <li>
                        <span class="werk-meta-label">Jahr</span>
                        <span class="werk-meta-value"><?php echo htmlspecialchars($werk['jahr']); ?></span>
                    </li>
                    <li>
                        <span class="werk-meta-label">Technik</span>
                        <span class="werk-meta-value"><?php echo htmlspecialchars($werk['technik']); ?></span>
                    </li>
                    <li>
                        <span class="werk-meta-label">Größe</span>
                        <span class="werk-meta-value">
                            <?php echo number_format($werk['breite'], 0); ?> × <?php echo number_format($werk['hoehe'], 0); ?> cm
                        </span>
                    </li>
                </ul>
                
                <?php if (!empty($werk['beschreibung'])): ?>
                    <div class="werk-description">
                        <?php echo nl2br(htmlspecialchars($werk['beschreibung'])); ?>
                    </div>
                <?php endif; ?>
                
                <div style="margin-top: 2rem;">
                    <a href="galerie" class="btn">← Zurück zur Galerie</a>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Lightbox für Vollbildansicht -->
<div id="lightbox" class="lightbox">
    <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
    <div class="lightbox-content">
        <img id="lightbox-image" class="lightbox-image" src="" alt="">
    </div>
</div>

<script>
// Bild anklickbar machen für Vollbildansicht
document.getElementById('werk-image').addEventListener('click', function() {
    const lightbox = document.getElementById('lightbox');
    const lightboxImage = document.getElementById('lightbox-image');
    
    lightboxImage.src = this.src;
    lightboxImage.alt = this.alt;
    
    lightbox.classList.add('active');
    document.body.style.overflow = 'hidden';
});

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    lightbox.classList.remove('active');
    document.body.style.overflow = '';
}

// ESC-Taste zum Schließen
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLightbox();
    }
});

// Klick außerhalb des Bildes
document.getElementById('lightbox').addEventListener('click', function(e) {
    if (e.target === this) {
        closeLightbox();
    }
});
</script>

<?php include 'includes/footer.php'; ?>
