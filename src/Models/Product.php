<?php
namespace HomelyStores\Models;

class Product extends Model {
    protected $table = 'products';
    protected $fillable = ['category_id', 'name', 'description', 'price', 'stock_kg', 'image_url'];

    public function __construct() {
        parent::__construct();
    }

    public function getWithCategory($productId = null) {
        $sql = "SELECT p.*, c.name as category_name 
                FROM {$this->table} p 
                LEFT JOIN categories c ON p.category_id = c.id";

        if ($productId) {
            $sql .= " WHERE p.id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('i', $productId);
        } else {
            $stmt = $this->db->prepare($sql);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        
        return $productId ? $result->fetch_assoc() : $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getByCategory($categoryId) {
        $sql = "SELECT p.*, c.name as category_name 
                FROM {$this->table} p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.category_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $categoryId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function updateStock($productId, $quantity) {
        $sql = "UPDATE {$this->table} SET stock_kg = stock_kg - ? WHERE id = ? AND stock_kg >= ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('did', $quantity, $productId, $quantity);
        return $stmt->execute();
    }

    public function search($query) {
        $search = "%$query%";
        $sql = "SELECT p.*, c.name as category_name 
                FROM {$this->table} p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.name LIKE ? OR p.description LIKE ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ss', $search, $search);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getFeatured($limit = 4) {
        $sql = "SELECT p.*, c.name as category_name 
                FROM {$this->table} p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.stock_kg > 0 
                ORDER BY RAND() 
                LIMIT ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}