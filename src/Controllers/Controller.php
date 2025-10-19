<?php
namespace HomelyStores\Controllers;

use HomelyStores\Config\Database;

class Controller {
    protected $db;
    protected $user;
    
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    protected function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    protected function isAdmin() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }

    protected function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: /HomelyStores/login.php');
            exit;
        }
    }

    protected function requireAdmin() {
        if (!$this->isAdmin()) {
            header('Location: /HomelyStores');
            exit;
        }
    }

    protected function redirect($path) {
        header("Location: /HomelyStores/$path");
        exit;
    }

    protected function view($template, $data = []) {
        extract($data);
        require_once __DIR__ . '/../../views/' . $template . '.php';
    }

    protected function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}