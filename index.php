<?php
/**
 * Startseite - Homepage der Galerie
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/Werk.php';

$werkModel = new Werk();
$neueste_werke = array_slice($werkModel->getAll(true), 0, 6);

$pageTitle = 'Walter Strübing - Digitale Galerie';

include 'includes/header.php';
?>

<main class="content-wrapper">
    <section class="hero">
        <div class="container">
            <h1>Willkommen in der Galerie</h1>
            <p>Entdecken Sie die realistischen Ölgemälde von Walter Strübing – 
               Porträts und Landschaften, die mit Leidenschaft und Präzision geschaffen wurden.</p>
        </div>
    </section>
    
    <section class="container">
        <h2 style="text-align: center; margin-bottom: 3rem;">Neueste Werke</h2>
        
        <?php if (empty($neueste_werke)): ?>
            <p style="text-align: center; color: #666;">Derzeit sind noch keine Werke verfügbar.</p>
        <?php else: ?>
            <div class="gallery-grid">
                <?php foreach ($neueste_werke as $werk): ?>
                    <div class="gallery-item">
                        <a href="<?php echo base_url('werk/' . $werk['id']); ?>" class="gallery-item-link">
                            <?php if (!empty($werk['thumbnail_dateiname'])): ?>
                                <img 
                                    src="uploads/thumbnails/<?php echo htmlspecialchars($werk['thumbnail_dateiname']); ?>" 
                                    alt="<?php echo htmlspecialchars($werk['titel']); ?>"
                                    class="gallery-item-image"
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
            
            <div style="text-align: center; margin-top: 3rem;">
                <a href="<?php echo base_url('galerie'); ?>" class="btn">Alle Werke ansehen</a>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
