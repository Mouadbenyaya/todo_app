<?php 
class Query {
    private Database $db;
    public function __construct(Database $db) {
        $this->db = $db;
    }
    
    public function select(string $table, array $columns = ['*'], array $where = []): array {
        $conn = $this->db->getConnection();
        if (!$conn) {
            throw new Exception("Database connection not established.");
        }

        $columnsList = implode(', ', $columns);
        $sql = "SELECT {$columnsList} FROM {$table}";

        if (!empty($where)) {
            $conditions = [];
            foreach ($where as $column => $value) {
                $conditions[] = "{$column} = :{$column}";
            }
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }

        try {
            $stmt = $conn->prepare($sql);
            foreach ($where as $column => $value) {
                $stmt->bindValue(":{$column}", $value);
            }
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Query failed: " . $e->getMessage());
        }
    }
    public function insert(string $table, array $data): bool {
        $conn = $this->db->getConnection();
        if (!$conn) {
            throw new Exception("Database connection not established.");
        }

        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_map(fn($col) => ":{$col}", array_keys($data)));
        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";

        try {
            $stmt = $conn->prepare($sql);
            foreach ($data as $column => $value) {
                $stmt->bindValue(":{$column}", $value);
            }
            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Insert failed: " . $e->getMessage());
        }
    }
    public function update(string $table, array $data, array $where): bool {
        $conn = $this->db->getConnection();
        if (!$conn) {
            throw new Exception("Database connection not established.");
        }

        $setClauses = [];
        foreach ($data as $column => $value) {
            $setClauses[] = "{$column} = :set_{$column}";
        }
        $setString = implode(', ', $setClauses);

        $conditions = [];
        foreach ($where as $column => $value) {
            $conditions[] = "{$column} = :where_{$column}";
        }
        $whereString = implode(' AND ', $conditions);

        $sql = "UPDATE {$table} SET {$setString} WHERE {$whereString}";

        try {
            $stmt = $conn->prepare($sql);
            foreach ($data as $column => $value) {
                $stmt->bindValue(":set_{$column}", $value);
            }
            foreach ($where as $column => $value) {
                $stmt->bindValue(":where_{$column}", $value);
            }
            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Update failed: " . $e->getMessage());
        }
    }
    public function delete(string $table, array $where): bool {
        $conn = $this->db->getConnection();
        if (!$conn) {
            throw new Exception("Database connection not established.");
        }

        $conditions = [];
        foreach ($where as $column => $value) {
            $conditions[] = "{$column} = :{$column}";
        }
        $whereString = implode(' AND ', $conditions);

        $sql = "DELETE FROM {$table} WHERE {$whereString}";

        try {
            $stmt = $conn->prepare($sql);
            foreach ($where as $column => $value) {
                $stmt->bindValue(":{$column}", $value);
            }
            return $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Delete failed: " . $e->getMessage());
        }
    }
}