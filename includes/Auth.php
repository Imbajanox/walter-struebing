<?php
/**
 * Session-Management und Authentifizierung
 */

class Auth {
    private $db;
    private $config;
    
    public function __construct() {
        $this->db = Database::getInstance();
        $this->config = require __DIR__ . '/../config/config.php';
        $this->startSession();
    }
    
    /**
     * Sichere Session starten
     */
    private function startSession() {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_only_cookies', 1);
            ini_set('session.cookie_secure', 0); // Bei HTTPS auf 1 setzen
            
            session_start();
            
            // Session-Regeneration für Sicherheit
            if (!isset($_SESSION['initiated'])) {
                session_regenerate_id(true);
                $_SESSION['initiated'] = true;
            }
        }
    }
    
    /**
     * Benutzer einloggen
     */
    public function login($benutzername, $passwort) {
        try {
            $sql = "SELECT id, benutzername, passwort_hash, email 
                    FROM benutzer 
                    WHERE benutzername = :benutzername 
                    LIMIT 1";
            
            $user = $this->db->fetchOne($sql, ['benutzername' => $benutzername]);
            
            if ($user && password_verify($passwort, $user['passwort_hash'])) {
                // Login erfolgreich
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['benutzername'] = $user['benutzername'];
                $_SESSION['logged_in'] = true;
                $_SESSION['login_time'] = time();
                
                // Letzten Login aktualisieren
                $this->updateLastLogin($user['id']);
                
                return true;
            }
            
            return false;
            
        } catch (Exception $e) {
            error_log("Login-Fehler: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Letzten Login-Zeitpunkt aktualisieren
     */
    private function updateLastLogin($userId) {
        $sql = "UPDATE benutzer SET letzter_login = NOW() WHERE id = :id";
        $this->db->execute($sql, ['id' => $userId]);
    }
    
    /**
     * Benutzer ausloggen
     */
    public function logout() {
        $_SESSION = [];
        
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
        
        session_destroy();
    }
    
    /**
     * Prüfen, ob Benutzer eingeloggt ist
     */
    public function isLoggedIn() {
        if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            return false;
        }
        
        // Session-Timeout prüfen
        $sessionLifetime = $this->config['security']['session_lifetime'];
        if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > $sessionLifetime)) {
            $this->logout();
            return false;
        }
        
        return true;
    }
    
    /**
     * Zugriff nur für eingeloggte Benutzer
     */
    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
    }
    
    /**
     * CSRF-Token generieren
     */
    public function generateCsrfToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * CSRF-Token validieren
     */
    public function validateCsrfToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Aktuellen Benutzer abrufen
     */
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        $sql = "SELECT id, benutzername, email FROM benutzer WHERE id = :id";
        return $this->db->fetchOne($sql, ['id' => $_SESSION['user_id']]);
    }
}
