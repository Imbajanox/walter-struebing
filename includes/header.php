<?php
/**
 * Header-Include für alle Frontend-Seiten
 */

$currentPage = basename($_SERVER['PHP_SELF']);
$config = require __DIR__ . '/../config/config.php';
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Digitale Galerie der Gemälde von Walter Strübing - Realistische Ölgemälde">
    <title><?php echo $pageTitle ?? 'Walter Strübing - Galerie'; ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="<?php echo base_url('css/style.css'); ?>">
</head>
<body>
    <header class="site-header">
        <div class="header-container">
            <div class="site-title">
                <a href="<?php echo base_url(); ?>">Walter Strübing</a>
            </div>
            
            <nav class="main-nav">
                <ul>
                    <li><a href="<?php echo base_url(); ?>" class="<?php echo $currentPage === 'index.php' ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="<?php echo base_url('galerie'); ?>" class="<?php echo $currentPage === 'galerie.php' ? 'active' : ''; ?>">Galerie</a></li>
                    <li><a href="<?php echo base_url('kuenstler'); ?>" class="<?php echo $currentPage === 'kuenstler.php' ? 'active' : ''; ?>">Künstler</a></li>
                    <li><a href="<?php echo base_url('kontakt'); ?>" class="<?php echo $currentPage === 'kontakt.php' ? 'active' : ''; ?>">Kontakt</a></li>
                </ul>
            </nav>
        </div>
    </header>
