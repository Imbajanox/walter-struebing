<?php
/**
 * Konfigurations-Beispieldatei
 * Kopiere diese Datei zu config.php und passe die Werte an
 */

return [
    'database' => [
        'host' => 'localhost',
        'dbname' => 'walter_strubing_galerie',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4'
    ],
    
    'app' => [
        'name' => 'Walter Strübing - Galerie',
        'url' => 'http://localhost/walter-strübing',
        'timezone' => 'Europe/Berlin'
    ],
    
    'upload' => [
        'max_file_size' => 5242880, // 5 MB in Bytes
        'allowed_types' => ['image/jpeg', 'image/png', 'image/jpg'],
        'upload_dir' => __DIR__ . '/../uploads/',
        'thumbnail_dir' => __DIR__ . '/../uploads/thumbnails/',
        'thumbnail_width' => 400,
        'thumbnail_height' => 400
    ],
    
    'email' => [
        'from' => 'noreply@example.com',
        'to' => 'kontakt@example.com',
        'smtp_host' => '',
        'smtp_port' => 587,
        'smtp_user' => '',
        'smtp_pass' => ''
    ],
    
    'security' => [
        'session_lifetime' => 3600, // 1 Stunde in Sekunden
        'csrf_token_name' => 'csrf_token'
    ]
];
