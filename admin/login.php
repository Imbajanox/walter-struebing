<?php
/**
 * Login-Seite für Administratoren
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/Auth.php';

$auth = new Auth();

// Wenn bereits eingeloggt, weiterleiten
if ($auth->isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $benutzername = $_POST['benutzername'] ?? '';
    $passwort = $_POST['passwort'] ?? '';
    
    if (empty($benutzername) || empty($passwort)) {
        $error = 'Bitte füllen Sie alle Felder aus.';
    } else {
        if ($auth->login($benutzername, $passwort)) {
            header('Location: index.php');
            exit;
        } else {
            $error = 'Ungültiger Benutzername oder Passwort.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin-Login - Walter Strübing Galerie</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <h1>Admin-Login</h1>
            <p class="subtitle">Walter Strübing Galerie</p>
            
            <?php if ($error): ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="benutzername">Benutzername</label>
                    <input 
                        type="text" 
                        id="benutzername" 
                        name="benutzername" 
                        required 
                        autofocus
                        value="<?php echo htmlspecialchars($_POST['benutzername'] ?? ''); ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label for="passwort">Passwort</label>
                    <input 
                        type="password" 
                        id="passwort" 
                        name="passwort" 
                        required
                    >
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Anmelden</button>
            </form>
            
            <p class="login-footer">
                <a href="../index.php">← Zurück zur Galerie</a>
            </p>
        </div>
    </div>
</body>
</html>
