<?php
/**
 * Kontakt-Seite mit Formular
 */

$pageTitle = 'Kontakt - Walter Strübing';
$success = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Formular-Daten
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $betreff = trim($_POST['betreff'] ?? '');
    $nachricht = trim($_POST['nachricht'] ?? '');
    
    // Validierung
    if (empty($name)) {
        $errors[] = 'Bitte geben Sie Ihren Namen ein.';
    }
    
    if (empty($email)) {
        $errors[] = 'Bitte geben Sie Ihre E-Mail-Adresse ein.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Bitte geben Sie eine gültige E-Mail-Adresse ein.';
    }
    
    if (empty($betreff)) {
        $errors[] = 'Bitte geben Sie einen Betreff ein.';
    }
    
    if (empty($nachricht)) {
        $errors[] = 'Bitte geben Sie eine Nachricht ein.';
    }
    
    // Wenn keine Fehler, E-Mail versenden
    if (empty($errors)) {
        $config = require __DIR__ . '/config/config.php';
        
        $to = $config['email']['to'];
        $from = $config['email']['from'];
        $subject = 'Kontaktformular: ' . $betreff;
        
        $message = "Neue Nachricht vom Kontaktformular\n\n";
        $message .= "Name: $name\n";
        $message .= "E-Mail: $email\n";
        $message .= "Betreff: $betreff\n\n";
        $message .= "Nachricht:\n$nachricht\n";
        
        $headers = "From: $from\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        
        if (mail($to, $subject, $message, $headers)) {
            $success = true;
            // Formular-Felder leeren
            $name = $email = $betreff = $nachricht = '';
        } else {
            $errors[] = 'Fehler beim Versenden der Nachricht. Bitte versuchen Sie es später erneut.';
        }
    }
}

include 'includes/header.php';
?>

<main class="content-wrapper">
    <div class="container">
        <h1 style="text-align: center; margin-bottom: 1rem;">Kontakt</h1>
        <p style="text-align: center; color: #666; max-width: 600px; margin: 0 auto 3rem;">
            Haben Sie Fragen zu den Werken oder möchten Sie mehr erfahren? 
            Senden Sie uns eine Nachricht – wir freuen uns auf Ihre Anfrage.
        </p>
        
        <div class="contact-form">
            <?php if ($success): ?>
                <div class="alert alert-success" style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 20px; text-align: center;">
                    Vielen Dank für Ihre Nachricht! Wir werden uns baldmöglichst bei Ihnen melden.
                </div>
            <?php endif; ?>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error" style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="name">Name *</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        required
                        value="<?php echo htmlspecialchars($name ?? ''); ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label for="email">E-Mail *</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        required
                        value="<?php echo htmlspecialchars($email ?? ''); ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label for="betreff">Betreff *</label>
                    <input 
                        type="text" 
                        id="betreff" 
                        name="betreff" 
                        required
                        value="<?php echo htmlspecialchars($betreff ?? ''); ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label for="nachricht">Nachricht *</label>
                    <textarea 
                        id="nachricht" 
                        name="nachricht" 
                        required
                        rows="8"
                    ><?php echo htmlspecialchars($nachricht ?? ''); ?></textarea>
                </div>
                
                <div style="text-align: center;">
                    <button type="submit" class="btn">Nachricht senden</button>
                </div>
            </form>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
