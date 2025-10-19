<?php
namespace HomelyStores\Controllers;

use HomelyStores\Models\Product;
use HomelyStores\Models\Category;

class ProductController extends Controller {
    private $productModel;
    private $categoryModel;

    public function __construct() {
        parent::__construct();
        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }

    public function index() {
        $categories = $this->categoryModel->findAll([], 'name');
        $category_id = $_GET['category'] ?? null;
        $search = $_GET['search'] ?? null;

        $conditions = [];
        if ($category_id) {
            $products = $this->productModel->getByCategory($category_id);
        } elseif ($search) {
            $products = $this->productModel->search($search);
        } else {
            $products = $this->productModel->getWithCategory();
        }

        return $this->view('products/index', [
            'products' => $products,
            'categories' => $categories,
            'selected_category' => $category_id,
            'search' => $search
        ]);
    }

    public function show($id) {
        $product = $this->productModel->getWithCategory($id);
        if (!$product) {
            $this->redirect('products.php');
        }

        return $this->view('products/show', [
            'product' => $product
        ]);
    }

    public function featured() {
        $products = $this->productModel->getFeatured(4);
        return $this->view('products/featured', [
            'products' => $products
        ]);
    }
}