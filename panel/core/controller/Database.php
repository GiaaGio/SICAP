<?php
class Database
{
    private static $instance = null;
    private $con;

    private function __construct()
    {
        date_default_timezone_set('America/Lima');

        // Detectar entorno local
        $isLocal = in_array($_SERVER['SERVER_NAME'], ['localhost', '127.0.0.1']);

        if ($isLocal) {
            // ✔ Credenciales de XAMPP
            $host = "localhost";
            $db   = "wxwdrnht_integrado_db"; // <-- tu base local
            $user = "root";
            $pass = "";
        } else {
            // ✔ Credenciales del hosting
            $host = getenv('DB_HOST') ?: '50.31.174.34';
            $db   = getenv('DB_NAME') ?: 'wxwdrnht_integrado_db';
            $user = getenv('DB_USER') ?: 'wxwdrnht_wxwdrnht_integrado_db';
            $pass = getenv('DB_PASS') ?: 'integrado_db2025.';
        }

        $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

        try {
            $this->con = new PDO($dsn, $user, $pass);
            $this->con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->con->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->con->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            $this->con->exec("SET time_zone = '-05:00'");
        } catch (PDOException $e) {
            error_log("Connection failed: " . $e->getMessage());
            throw new Exception("Error real: " . $e->getMessage());

        }
    }


    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection()
    {
        return $this->con;
    }

    public static function sanitizeInput($data)
    {
        return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }

    public function executeQuery($sql, $params = [])
    {
        try {
            $stmt = $this->con->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("Query error: " . $e->getMessage());
            throw new Exception("Error al procesar la solicitud.");
        }
    }
}
