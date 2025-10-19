<?php
namespace HomelyStores\Models;

class Category extends Model {
    protected $table = 'categories';
    protected $fillable = ['name', 'description'];

    public function __construct() {
        parent::__construct();
    }

    public function getWithProductCount() {
        $sql = "SELECT c.*, COUNT(p.id) as product_count 
                FROM {$this->table} c 
                LEFT JOIN products p ON c.id = p.category_id 
                GROUP BY c.id";
                
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getActiveCategories() {
        $sql = "SELECT c.* 
                FROM {$this->table} c 
                WHERE EXISTS (
                    SELECT 1 
                    FROM products p 
                    WHERE p.category_id = c.id 
                    AND p.stock_kg > 0
                )";
                
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}