<?php 
class Database {
    public array $data;
    private string $host;
    private string $username;
    private string $password;
    private string $database;
    private int $port;
    private ?PDO $conn = null;

    public function __construct(string $host, string $username, string $password, string $database, int $port) {
        $this->data = require __DIR__ . '/../data.php';
        $this->host = $this->data['host'];
        $this->username = $this->data['username'];
        $this->password = $this->data['password'];
        $this->database = $this->data['database'];
        $this->port = $this->data['port'];
        $this->connect();
    }

    private function connect() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->database};port={$this->port}";
            $this->conn = new PDO($dsn, $this->username, $this->password);
            // Set the PDO error mode to exception
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

        } catch(PDOException $e) {
            throw new PDOException("Connection failed: " . $e->getMessage());
        }
    }

    public function getConnection(): ?PDO {
        return $this->conn;
    }
}