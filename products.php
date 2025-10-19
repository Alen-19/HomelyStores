<?php
require_once 'includes/header.php';
require_once 'src/Config/Database.php';
require_once 'src/Models/Model.php';
require_once 'src/Models/Product.php';
require_once 'src/Models/Category.php';

use HomelyStores\Models\Product;
use HomelyStores\Models\Category;

$productModel = new Product();
$categoryModel = new Category();

// Get all categories for filter
$categories = $categoryModel->findAll([], 'name');
$category_list = [];
foreach ($categories as $category) {
    $category_list[$category['id']] = $category['name'];
}

// Get products based on filters
$category_id = $_GET['category'] ?? null;
$search = $_GET['search'] ?? null;

if ($category_id) {
    $products = $productModel->getByCategory($category_id);
} elseif ($search) {
    $products = $productModel->search($search);
} else {
    $products = $productModel->getWithCategory();
}
?>

<div class="product-filters">
    <form method="GET" class="filter-form">
        <div class="form-group">
            <input type="text" name="search" placeholder="Search products..." 
                value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
        </div>

        <div class="form-group">
            <select name="category">
                <option value="">All Categories</option>
                <?php foreach ($category_list as $id => $name): ?>
                    <option value="<?php echo $id; ?>" <?php echo (isset($_GET['category']) && $_GET['category'] == $id) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Filter</button>
        <?php if (!empty($_GET)): ?>
            <a href="products.php" class="btn">Clear Filters</a>
        <?php endif; ?>
    </form>
</div>

<div class="product-grid">
    <?php if (!empty($products)): ?>
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <?php if ($product['image_url']): ?>
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                         class="product-image">
                <?php else: ?>
                    <div class="product-image-placeholder">
                        <i class="fas fa-cookie"></i>
                    </div>
                <?php endif; ?>

            <div class="product-info">
                <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                <p class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></p>
                <p class="product-price">₹<?php echo number_format($product['price'], 2); ?> per kg</p>
                <p class="product-stock">Stock: <?php echo $product['stock_kg']; ?> kg</p>
                
                <?php if (isLoggedIn() && !isAdmin()): ?>
                    <div class="product-actions">
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">
                            Order Now
                        </a>
                        <?php
                        // Check if product is in user's wishlist
                        $wishlist_check = mysqli_query($conn, 
                            "SELECT id FROM wishlist 
                             WHERE user_id = {$_SESSION['user_id']} 
                             AND product_id = {$product['id']}");
                        $in_wishlist = mysqli_num_rows($wishlist_check) > 0;
                        ?>
                        <button onclick="toggleWishlist(<?php echo $product['id']; ?>)" 
                                class="btn-wishlist <?php echo $in_wishlist ? 'active' : ''; ?>"
                                id="wishlist-<?php echo $product['id']; ?>">
                            <i class="fas fa-heart"></i>
                        </button>
                    </div>
                <?php elseif (!isLoggedIn()): ?>
                    <a href="login.php" class="btn btn-primary">Login to Order</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-cookie-bite"></i>
            <p>No products found</p>
        </div>
    <?php endif; ?>
</div>

<script>
function toggleWishlist(productId) {
    fetch('ajax/toggle_wishlist.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + productId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const btn = document.getElementById('wishlist-' + productId);
            btn.classList.toggle('active');
        } else {
            alert(data.message || 'Error updating wishlist');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error updating wishlist');
    });
}
</script>

<style>
.product-filters {
    margin-bottom: 2rem;
    background: white;
    padding: 1rem;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.filter-form {
    display: flex;
    gap: 1rem;
    align-items: center;
    flex-wrap: wrap;
}

.filter-form .form-group {
    flex: 1;
    min-width: 200px;
}

.product-image-placeholder {
    height: 200px;
    background-color: var(--secondary-color);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 3rem;
}

.product-category {
    color: var(--secondary-color);
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}

.product-stock {
    color: var(--text-color);
    font-size: 0.9rem;
    margin: 0.5rem 0;
}

.product-actions {
    display: flex;
    gap: 0.5rem;
    margin-top: 1rem;
}

.btn-wishlist {
    background: none;
    border: none;
    color: #ccc;
    cursor: pointer;
    font-size: 1.2rem;
    padding: 0.5rem;
    transition: color 0.3s;
}

.btn-wishlist:hover,
.btn-wishlist.active {
    color: var(--error-color);
}

.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 4rem 2rem;
    color: #666;
}

.empty-state i {
    font-size: 5rem;
    color: #ddd;
    margin-bottom: 1rem;
}

.empty-state p {
    font-size: 1.2rem;
}
</style>

<?php require_once 'includes/footer.php'; ?>