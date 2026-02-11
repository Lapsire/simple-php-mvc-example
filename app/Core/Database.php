<?php 

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    // Singleton
    private static ?Database $instance = null;
    private PDO $pdo;

    public function __construct() 
    {
        require_once __DIR__ . "/config.php";

        $host = defined('DB_HOST') ? DB_HOST : 'localhost';
        $name = defined('DB_NAME') ? DB_NAME : 'db_name';
        $user = defined('DB_USER') ? DB_USER : 'user_name';
        $pass = defined('DB_PASS') ? DB_PASS : 'password';

        $dsn = "mysql:host={$host};dbname={$name};charset=utf8mb4";
     
        try {
            $this->pdo = new PDO($dsn, $user, $pass);

            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //  Display SQL errors
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); // Send associatives array
            $this->pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false); // Security for injection
        } catch (PDOException $e) {
            die("Error, impossible to connect to database : " . $e->getMessage());
        }
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getPdo(): PDO
    {
        return $this->pdo;
    }

}

?>