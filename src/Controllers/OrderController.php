<?php
namespace HomelyStores\Controllers;

use HomelyStores\Models\Order;
use HomelyStores\Models\Product;

class OrderController extends Controller {
    private $orderModel;
    private $productModel;

    public function __construct() {
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Get database connection
        require_once __DIR__ . '/../Config/Database.php';
        $this->db = \HomelyStores\Config\Database::getInstance()->getConnection();

        // Set user if logged in
        $this->user = isset($_SESSION['user_id']) ? [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'role' => $_SESSION['role']
        ] : null;

        $this->requireLogin();
        
        // Load model classes
        require_once __DIR__ . '/../Models/Order.php';
        require_once __DIR__ . '/../Models/Product.php';
        
        // Initialize models
        $this->orderModel = new Order();
        $this->productModel = new Product();
    }

    public function index() {
        $orders = $this->orderModel->getUserOrders($_SESSION['user_id']);
        include __DIR__ . '/../../views/orders/index.php';
    }

    public function show($id) {
        $order = $this->orderModel->getOrderWithDetails($id);
        
        if (!$order || $order['user_id'] !== $_SESSION['user_id']) {
            $this->redirect('orders.php');
        }

        return $this->view('orders/show', [
            'order' => $order
        ]);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('products.php');
        }

        $productId = $_POST['product_id'] ?? null;
        $quantity = $_POST['quantity'] ?? null;

        if (!$productId || !$quantity) {
            $_SESSION['error'] = 'Invalid order data';
            $this->redirect('product.php?id=' . $productId);
        }

        $product = $this->productModel->findById($productId);
        if (!$product || $product['stock_kg'] < $quantity) {
            $_SESSION['error'] = 'Product not available in requested quantity';
            $this->redirect('product.php?id=' . $productId);
        }

        try {
            $orderId = $this->orderModel->createOrder(
                $_SESSION['user_id'],
                [
                    [
                        'product_id' => $productId,
                        'quantity' => $quantity,
                        'price' => $product['price']
                    ]
                ],
                $quantity * $product['price'],
                $_POST['delivery_address'] ?? ''
            );

            $this->redirect('order.php?id=' . $orderId);
        } catch (\Exception $e) {
            $_SESSION['error'] = 'Failed to create order: ' . $e->getMessage();
            $this->redirect('product.php?id=' . $productId);
        }
    }

    public function updatePayment() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request method']);
        }

        $orderId = $_POST['order_id'] ?? null;
        $paymentId = $_POST['payment_id'] ?? null;

        if (!$orderId || !$paymentId) {
            $this->json(['success' => false, 'message' => 'Missing order or payment information']);
        }

        $order = $this->orderModel->findById($orderId);
        if (!$order || $order['user_id'] !== $_SESSION['user_id']) {
            $this->json(['success' => false, 'message' => 'Order not found']);
        }

        if ($this->orderModel->updatePaymentStatus($orderId, $paymentId)) {
            $this->json(['success' => true]);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to update payment status']);
        }
    }
}