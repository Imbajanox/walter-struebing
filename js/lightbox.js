/**
 * Lightbox-Funktionalität für die Galerie
 */

document.addEventListener('DOMContentLoaded', function() {
    const lightbox = document.getElementById('lightbox');
    const lightboxImage = document.getElementById('lightbox-image');
    const lightboxTitle = document.getElementById('lightbox-title');
    const lightboxMeta = document.getElementById('lightbox-meta');
    
    // Alle Galerie-Items
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    galleryItems.forEach(item => {
        const link = item.querySelector('.gallery-item-link');
        const img = item.querySelector('.gallery-item-image');
        
        if (img && link) {
            // Beim Klick auf das Bild, öffne Lightbox
            img.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                // Bild-URL vom Thumbnail zum Original ändern
                const thumbnailSrc = img.src;
                // Entferne '/thumbnails/' und das 'thumb_' Präfix aus dem Dateinamen
                const originalSrc = thumbnailSrc
                    .replace('/thumbnails/', '/')
                    .replace('/thumb_', '/');
                
                // Titel und Meta-Daten
                const titleElement = item.querySelector('.gallery-item-title');
                const metaElement = item.querySelector('.gallery-item-meta');
                
                // Lightbox befüllen
                lightboxImage.src = originalSrc;
                lightboxImage.alt = img.alt;
                
                if (titleElement) {
                    lightboxTitle.textContent = titleElement.textContent;
                }
                
                if (metaElement) {
                    lightboxMeta.textContent = metaElement.textContent;
                }
                
                // Lightbox anzeigen
                openLightbox();
            });
        }
    });
    
    // ESC-Taste zum Schließen
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && lightbox.classList.contains('active')) {
            closeLightbox();
        }
    });
    
    // Klick außerhalb des Bildes
    lightbox.addEventListener('click', function(e) {
        if (e.target === lightbox) {
            closeLightbox();
        }
    });
});

function openLightbox() {
    const lightbox = document.getElementById('lightbox');
    lightbox.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    lightbox.classList.remove('active');
    document.body.style.overflow = '';
}
