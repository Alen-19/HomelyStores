<?php
namespace HomelyStores\Models;

class Order extends Model {
    protected $table = 'orders';
    protected $fillable = ['user_id', 'total_amount', 'status', 'payment_id', 'delivery_address'];

    public function __construct() {
        parent::__construct();
    }

    public function createOrder($userId, $items, $totalAmount, $address) {
        try {
            $this->db->begin_transaction();

            // Create main order
            $sql = "INSERT INTO {$this->table} (user_id, total_amount, status, delivery_address) VALUES (?, ?, 'pending', ?)";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('ids', $userId, $totalAmount, $address);
            $stmt->execute();
            $orderId = $this->db->insert_id;

            // Create order items
            $itemSql = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
            $itemStmt = $this->db->prepare($itemSql);

            foreach ($items as $item) {
                $itemStmt->bind_param('iidd', $orderId, $item['product_id'], $item['quantity'], $item['price']);
                $itemStmt->execute();

                // Update product stock
                $productModel = new Product();
                if (!$productModel->updateStock($item['product_id'], $item['quantity'])) {
                    throw new \Exception("Failed to update stock for product {$item['product_id']}");
                }
            }

            $this->db->commit();
            return $orderId;
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function updatePaymentStatus($orderId, $paymentId) {
        $sql = "UPDATE {$this->table} SET payment_id = ?, status = 'paid' WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('si', $paymentId, $orderId);
        return $stmt->execute();
    }

    public function getOrderWithDetails($orderId) {
        $sql = "SELECT o.*, u.name as customer_name, u.email as customer_email 
                FROM {$this->table} o 
                JOIN users u ON o.user_id = u.id 
                WHERE o.id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $orderId);
        $stmt->execute();
        $order = $stmt->get_result()->fetch_assoc();

        if ($order) {
            // Get order items
            $itemSql = "SELECT oi.*, p.name as product_name 
                       FROM order_items oi 
                       JOIN products p ON oi.product_id = p.id 
                       WHERE oi.order_id = ?";
            $itemStmt = $this->db->prepare($itemSql);
            $itemStmt->bind_param('i', $orderId);
            $itemStmt->execute();
            $order['items'] = $itemStmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }

        return $order;
    }

    public function getUserOrders($userId) {
        $sql = "SELECT o.*,
                p.name as product_name,
                p.image_url
                FROM {$this->table} o 
                LEFT JOIN products p ON o.product_id = p.id
                WHERE o.user_id = ? 
                ORDER BY o.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getOrderStats() {
        $sql = "SELECT 
                COUNT(*) as total_orders,
                COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_orders,
                COUNT(CASE WHEN status = 'paid' THEN 1 END) as paid_orders,
                SUM(CASE WHEN status = 'paid' THEN total_amount ELSE 0 END) as total_revenue
                FROM {$this->table}";
                
        $result = $this->db->query($sql);
        return $result->fetch_assoc();
    }
}