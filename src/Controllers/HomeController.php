<?php
namespace HomelyStores\Controllers;

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../Models/Model.php';  // Base Model class must be loaded first
require_once __DIR__ . '/../Models/Product.php';  // Then classes that extend Model
require_once __DIR__ . '/../Models/Category.php';

use HomelyStores\Models\Product;
use HomelyStores\Models\Category;

class HomeController extends Controller {
    private $productModel;
    private $categoryModel;

    public function __construct() {
        session_start();
        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }

    public function index() {
        $categories = $this->categoryModel->findAll([], 'name ASC', 4);
        $featuredProducts = $this->productModel->getFeatured(4);

        return $this->view('home/index', [
            'categories' => $categories,
            'featuredProducts' => $featuredProducts
        ]);
    }
}