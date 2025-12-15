<?php
/**
 * Header für Admin-Bereich
 */

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<header class="admin-header">
    <div class="header-container">
        <div class="logo">
            <a href="index.php">Admin Panel</a>
        </div>
        
        <nav class="admin-nav">
            <a href="index.php" class="<?php echo $currentPage === 'index.php' ? 'active' : ''; ?>">Werke</a>
            <a href="../index.php" target="_blank">Galerie ansehen</a>
        </nav>
        
        <div class="user-menu">
            <span>Willkommen, <?php echo htmlspecialchars($_SESSION['benutzername'] ?? 'Admin'); ?></span>
            <a href="logout.php" class="btn btn-small">Abmelden</a>
        </div>
    </div>
</header>
