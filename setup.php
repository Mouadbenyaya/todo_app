<?php
require_once 'database/Database.php';

$config = require 'data.php';
$db = new Database($config['host'], $config['username'], $config['password'], $config['database'], $config['port']);
$conn = $db->getConnection();

try {
    $conn->exec(
        "CREATE TABLE IF NOT EXISTS users (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
    );

    $conn->exec(
        "CREATE TABLE IF NOT EXISTS todos (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id BIGINT UNSIGNED NOT NULL,
            title VARCHAR(255) NOT NULL,
            description TEXT NULL,
            is_done BOOLEAN DEFAULT FALSE,
            priority ENUM('low','medium','high') DEFAULT 'medium',
            due_date DATETIME NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
    );

    $conn->exec("CREATE INDEX IF NOT EXISTS idx_user_id ON todos(user_id);");
    $conn->exec("CREATE INDEX IF NOT EXISTS idx_is_done ON todos(is_done);");

    echo "Tables created successfully.";
} catch (PDOException $e) {
    echo "Error creating tables: " . $e->getMessage();
}
?>