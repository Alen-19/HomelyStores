<?php
namespace HomelyStores\Models;

require_once __DIR__ . '/../Config/Database.php';

use HomelyStores\Config\Database;

abstract class Model {
    protected $db;
    protected $table;
    protected $primaryKey = 'id';
    protected $fillable = [];

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function findAll($conditions = [], $orderBy = null) {
        $sql = "SELECT * FROM {$this->table}";

        if (!empty($conditions)) {
            $sql .= " WHERE ";
            $whereConditions = [];
            foreach ($conditions as $field => $value) {
                $whereConditions[] = "$field = ?";
            }
            $sql .= implode(' AND ', $whereConditions);
        }

        if ($orderBy) {
            $sql .= " ORDER BY $orderBy";
        }

        $stmt = $this->db->prepare($sql);

        if (!empty($conditions)) {
            $types = str_repeat('s', count($conditions));
            $stmt->bind_param($types, ...array_values($conditions));
        }

        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function create($data) {
        $fields = array_intersect_key($data, array_flip($this->fillable));
        
        $sql = "INSERT INTO {$this->table} (" . implode(', ', array_keys($fields)) . ") 
                VALUES (" . str_repeat('?,', count($fields) - 1) . "?)";
        
        $stmt = $this->db->prepare($sql);
        $types = str_repeat('s', count($fields));
        $stmt->bind_param($types, ...array_values($fields));
        
        if ($stmt->execute()) {
            return $this->findById($stmt->insert_id);
        }
        return false;
    }

    public function update($id, $data) {
        $fields = array_intersect_key($data, array_flip($this->fillable));
        
        $sql = "UPDATE {$this->table} SET ";
        $updates = [];
        foreach ($fields as $field => $value) {
            $updates[] = "$field = ?";
        }
        $sql .= implode(', ', $updates);
        $sql .= " WHERE {$this->primaryKey} = ?";

        $stmt = $this->db->prepare($sql);
        $types = str_repeat('s', count($fields)) . 'i';
        $values = array_values($fields);
        $values[] = $id;
        $stmt->bind_param($types, ...$values);

        return $stmt->execute();
    }

    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function count($conditions = []) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table}";

        if (!empty($conditions)) {
            $sql .= " WHERE ";
            $whereConditions = [];
            foreach ($conditions as $field => $value) {
                $whereConditions[] = "$field = ?";
            }
            $sql .= implode(' AND ', $whereConditions);
        }

        $stmt = $this->db->prepare($sql);

        if (!empty($conditions)) {
            $types = str_repeat('s', count($conditions));
            $stmt->bind_param($types, ...array_values($conditions));
        }

        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc()['count'];
    }
}