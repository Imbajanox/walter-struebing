<?php
/**
 * Datenbankverbindungs-Klasse mit PDO
 */

class Database {
    private static $instance = null;
    private $connection;
    private $config;
    
    /**
     * Konstruktor - privat für Singleton Pattern
     */
    private function __construct() {
        $this->config = require __DIR__ . '/config.php';
        $this->connect();
    }
    
    /**
     * Verhindert das Klonen der Instanz
     */
    private function __clone() {}
    
    /**
     * Singleton-Instanz abrufen
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Datenbankverbindung herstellen
     */
    private function connect() {
        try {
            $dbConfig = $this->config['database'];
            $dsn = "mysql:host={$dbConfig['host']};dbname={$dbConfig['dbname']};charset={$dbConfig['charset']}";
            
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$dbConfig['charset']}"
            ];
            
            $this->connection = new PDO(
                $dsn,
                $dbConfig['username'],
                $dbConfig['password'],
                $options
            );
            
        } catch (PDOException $e) {
            error_log("Datenbankverbindungsfehler: " . $e->getMessage());
            throw new Exception("Datenbankverbindung fehlgeschlagen. Bitte versuchen Sie es später erneut.");
        }
    }
    
    /**
     * PDO-Verbindung abrufen
     */
    public function getConnection() {
        return $this->connection;
    }
    
    /**
     * Prepared Statement ausführen
     */
    public function query($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("Datenbankabfrage-Fehler: " . $e->getMessage());
            throw new Exception("Datenbankabfrage fehlgeschlagen.");
        }
    }
    
    /**
     * Einzelne Zeile abrufen
     */
    public function fetchOne($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetch();
    }
    
    /**
     * Alle Zeilen abrufen
     */
    public function fetchAll($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }
    
    /**
     * INSERT/UPDATE/DELETE ausführen
     */
    public function execute($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->rowCount();
    }
    
    /**
     * Letzte Insert-ID abrufen
     */
    public function lastInsertId() {
        return $this->connection->lastInsertId();
    }
}

/**
 * Hilfsfunktion für die Basis-URL
 */
function base_url($path = '') {
    $config = require __DIR__ . '/config.php';
    $base = rtrim($config['app']['base_path'], '/');
    $path = ltrim($path, '/');
    return $base . ($path ? '/' . $path : '');
}
