<?php
require_once 'includes/header.php';

if (!isLoggedIn() || isAdmin()) {
    header("Location: index.php");
    exit;
}

// Get user's wishlist items
$query = "SELECT p.*, c.name as category_name 
          FROM wishlist w
          JOIN products p ON w.product_id = p.id
          LEFT JOIN categories c ON p.category_id = c.id
          WHERE w.user_id = ?
          ORDER BY w.created_at DESC";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<div class="page-header">
    <h1>My Wishlist</h1>
</div>

<?php if (mysqli_num_rows($result) === 0): ?>
    <div class="empty-state">
        <i class="fas fa-heart"></i>
        <p>Your wishlist is empty</p>
        <a href="products.php" class="btn btn-primary">Browse Products</a>
    </div>
<?php else: ?>
    <div class="product-grid">
        <?php while ($product = mysqli_fetch_assoc($result)): ?>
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
                    
                    <div class="product-actions">
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">
                            Order Now
                        </a>
                        <button onclick="toggleWishlist(<?php echo $product['id']; ?>)" 
                                class="btn-wishlist active"
                                id="wishlist-<?php echo $product['id']; ?>">
                            <i class="fas fa-heart"></i>
                        </button>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php endif; ?>

<style>
.page-header {
    margin-bottom: 2rem;
}

.empty-state {
    text-align: center;
    padding: 3rem;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.empty-state i {
    font-size: 3rem;
    color: var(--error-color);
    margin-bottom: 1rem;
}

.empty-state p {
    font-size: 1.2rem;
    color: var(--text-color);
    margin-bottom: 1.5rem;
}
</style>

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
            // Remove the product card from the grid
            const card = document.getElementById('wishlist-' + productId).closest('.product-card');
            card.remove();

            // Check if the grid is empty
            const grid = document.querySelector('.product-grid');
            if (grid && grid.children.length === 0) {
                location.reload(); // Reload to show empty state
            }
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

<?php require_once 'includes/footer.php'; ?>