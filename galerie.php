<?php
/**
 * Galerie - Übersicht aller Werke
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/Werk.php';

$werkModel = new Werk();

// Filter nach Technik (optional)
$technik_filter = $_GET['technik'] ?? null;
if ($technik_filter) {
    $werke = $werkModel->getByTechnik($technik_filter);
} else {
    $werke = $werkModel->getAll(true);
}

$techniken = $werkModel->getAllTechniken();

$pageTitle = 'Galerie - Walter Strübing';

include 'includes/header.php';
?>

<main class="content-wrapper">
    <div class="container">
        <h1 style="text-align: center; margin-bottom: 2rem;">Galerie</h1>
        
        <?php if (!empty($techniken) && count($techniken) > 1): ?>
            <div style="text-align: center; margin-bottom: 3rem;">
                <a href="<?php echo base_url('galerie'); ?>" class="btn <?php echo !$technik_filter ? 'active' : ''; ?>" 
                   style="margin: 0 0.5rem 0.5rem 0;">Alle</a>
                <?php foreach ($techniken as $t): ?>
                    <a href="<?php echo base_url('galerie?technik=' . urlencode($t['technik'])); ?>" 
                       class="btn <?php echo $technik_filter === $t['technik'] ? 'active' : ''; ?>"
                       style="margin: 0 0.5rem 0.5rem 0;">
                        <?php echo htmlspecialchars($t['technik']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <?php if (empty($werke)): ?>
            <p style="text-align: center; color: #666;">Keine Werke gefunden.</p>
        <?php else: ?>
            <div class="gallery-grid">
                <?php foreach ($werke as $werk): ?>
                    <div class="gallery-item" data-werk-id="<?php echo $werk['id']; ?>">
                        <a href="<?php echo base_url('werk/' . $werk['id']); ?>" class="gallery-item-link">
                            <?php if (!empty($werk['thumbnail_dateiname'])): ?>
                                <img 
                                    src="uploads/thumbnails/<?php echo htmlspecialchars($werk['thumbnail_dateiname']); ?>" 
                                    alt="<?php echo htmlspecialchars($werk['titel']); ?>"
                                    class="gallery-item-image"
                                    loading="lazy"
                                >
                            <?php endif; ?>
                            <div class="gallery-item-overlay">
                                <h3 class="gallery-item-title"><?php echo htmlspecialchars($werk['titel']); ?></h3>
                                <div class="gallery-item-meta">
                                    <?php echo htmlspecialchars($werk['jahr']); ?> · <?php echo htmlspecialchars($werk['technik']); ?>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<!-- Lightbox -->
<div id="lightbox" class="lightbox">
    <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
    <div class="lightbox-content">
        <img id="lightbox-image" class="lightbox-image" src="" alt="">
        <div class="lightbox-info">
            <div class="lightbox-title" id="lightbox-title"></div>
            <div class="lightbox-meta" id="lightbox-meta"></div>
        </div>
    </div>
</div>

<script src="<?php echo base_url('js/lightbox.js'); ?>"></script>

<?php include 'includes/footer.php'; ?>
