<?php
/**
 * Künstler-Seite
 */

$pageTitle = 'Der Künstler - Walter Strübing';

include 'includes/header.php';
?>

<main class="content-wrapper">
    <div class="container">
        <article class="artist-section">
            <div class="artist-intro">
                <div>
                    <!-- Platzhalter für ein Porträt-Foto -->
                    <!-- <img src="assets/portrait.jpg" alt="Walter Strübing" class="artist-portrait"> -->
                    <div style="width: 100%; aspect-ratio: 3/4; background-color: #f0f0f0; display: flex; align-items: center; justify-content: center; color: #999; border-radius: 4px;">
                        Porträt-Foto
                    </div>
                </div>
                
                <div class="artist-bio">
                    <h1>Walter Strübing</h1>
                    <p class="years">1930 - 2020</p>
                    <p>Maler realistischer Ölgemälde</p>
                </div>
            </div>
            
            <div class="artist-content">
                <h2>Über den Künstler</h2>
                
                <p>
                    Walter Strübing widmete sich sein Leben lang der realistischen Malerei. 
                    Mit großer Hingabe und handwerklichem Können schuf er Porträts und Landschaften, 
                    die durch ihre Detailtreue und emotionale Tiefe bestechen.
                </p>
                
                <p>
                    Seine Werke zeichnen sich durch eine präzise Beobachtungsgabe und meisterhafte 
                    Beherrschung der Öl-auf-Leinwand-Technik aus. Jedes Gemälde spiegelt nicht nur 
                    technisches Können wider, sondern auch eine tiefe Verbundenheit zum dargestellten Motiv.
                </p>
                
                <p>
                    Die Gemälde von Walter Strübing laden den Betrachter ein, innezuhalten und die 
                    Schönheit im Detail zu entdecken. Von ausdrucksstarken Porträts bis hin zu 
                    atmosphärischen Landschaften – jedes Werk erzählt seine eigene Geschichte.
                </p>
                
                <h2 style="margin-top: 3rem;">Künstlerische Philosophie</h2>
                
                <p>
                    <em>"Die Kunst liegt darin, die Welt so zu sehen, wie sie wirklich ist – 
                    und dennoch die Schönheit in jedem Moment zu erkennen."</em>
                </p>
                
                <p>
                    Walter Strübings Arbeitsweise war von Geduld und Präzision geprägt. 
                    Stundenlang arbeitete er an den Nuancen von Licht und Schatten, 
                    um seinen Werken Leben einzuhauchen.
                </p>
                
                <div style="text-align: center; margin-top: 3rem;">
                    <a href="galerie.php" class="btn">Werke ansehen</a>
                </div>
            </div>
        </article>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
