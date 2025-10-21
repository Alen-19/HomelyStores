<?php
require_once 'includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$product_id = $_GET['id'];
$query = "SELECT p.*, c.name as category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE p.id = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$product = mysqli_fetch_assoc($result)) {
    header("Location: products.php");
    exit;
}

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn() && !isAdmin()) {
    // Check if profile is complete
    if (!isProfileComplete()) {
        header("Location: complete_profile.php");
        exit;
    }
    
    $quantity = floatval($_POST['quantity']);
    
    // Validate quantity
    if ($quantity < 1 || $quantity > 5) {
        $error_message = "Please select a quantity between 1 and 5 kg";
    } elseif ($quantity > $product['stock_kg']) {
        $error_message = "Not enough stock available";
    } else {
        $total_price = $quantity * $product['price'];
        
        // Create order
        $stmt = mysqli_prepare($conn, "INSERT INTO orders (user_id, product_id, quantity_kg, total_price) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iidd", $_SESSION['user_id'], $product_id, $quantity, $total_price);
        
        if (mysqli_stmt_execute($stmt)) {
            $order_id = mysqli_insert_id($conn);
            
            // Update stock
            $new_stock = $product['stock_kg'] - $quantity;
            mysqli_query($conn, "UPDATE products SET stock_kg = $new_stock WHERE id = $product_id");
            
            // Redirect to payment page
            header("Location: payment.php?order_id=" . $order_id);
            exit;
        } else {
            $error_message = "Error placing order. Please try again.";
        }
    }
}
?>

<div class="product-details">
    <div class="product-image-container">
        <?php if ($product['image_url']): ?>
            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                 alt="<?php echo htmlspecialchars($product['name']); ?>" 
                 class="product-image">
        <?php else: ?>
            <div class="product-image-placeholder">
                <i class="fas fa-cookie"></i>
            </div>
        <?php endif; ?>
    </div>

    <div class="product-info-container">
        <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>
        <p class="product-category">Category: <?php echo htmlspecialchars($product['category_name']); ?></p>
        <p class="product-price">₹<?php echo number_format($product['price'], 2); ?> per kg</p>
        <p class="product-stock">Available Stock: <?php echo $product['stock_kg']; ?> kg</p>
        
        <div class="product-description">
            <h3>Description</h3>
            <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
        </div>

        <?php if ($success_message): ?>
            <div class="message message-success">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="message message-error">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <?php if (isLoggedIn() && !isAdmin() && $product['stock_kg'] > 0): ?>
            <?php if (!isProfileComplete()): ?>
                <div class="profile-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <p>Please complete your profile before placing an order</p>
                    <a href="complete_profile.php" class="btn btn-warning">
                        <i class="fas fa-user-circle"></i> Complete Profile
                    </a>
                </div>
            <?php else: ?>
            <div id="orderMessage" class="message" style="display: none;"></div>
            <form id="orderForm" class="order-form">
                <div class="form-group">
                    <label for="quantity">Quantity (kg):</label>
                    <input type="number" id="quantity" name="quantity" 
                           min="1" max="5" step="0.1" 
                           value="1" required>
                    <span class="form-help">Maximum 5 kg per order</span>
                </div>

                <div class="total-price">
                    Total: ₹<span id="totalAmount"><?php echo number_format($product['price'], 2); ?></span>
                </div>

                <button type="submit" class="btn btn-primary">Place Order</button>
            </form>

            <?php
            // Check if product is in user's wishlist
            $wishlist_check = mysqli_query($conn, 
                "SELECT id FROM wishlist 
                 WHERE user_id = {$_SESSION['user_id']} 
                 AND product_id = $product_id");
            $in_wishlist = mysqli_num_rows($wishlist_check) > 0;
            ?>
            <button onclick="toggleWishlist(<?php echo $product_id; ?>)" 
                    class="btn-wishlist <?php echo $in_wishlist ? 'active' : ''; ?>"
                    id="wishlist-<?php echo $product_id; ?>">
                <i class="fas fa-heart"></i> 
                <?php echo $in_wishlist ? 'Remove from Wishlist' : 'Add to Wishlist'; ?>
            </button>
            <?php endif; ?>
        <?php elseif (!isLoggedIn()): ?>
            <a href="login.php" class="btn btn-primary">Login to Order</a>
        <?php elseif ($product['stock_kg'] <= 0): ?>
            <p class="out-of-stock">Sorry, this product is currently out of stock</p>
        <?php endif; ?>
    </div>
</div>

<script>
const pricePerKg = <?php echo $product['price']; ?>;
const quantityInput = document.getElementById('quantity');
const totalAmount = document.getElementById('totalAmount');

if (quantityInput) {
    quantityInput.addEventListener('input', function() {
        const quantity = parseFloat(this.value) || 0;
        const total = (quantity * pricePerKg).toFixed(2);
        totalAmount.textContent = total;
    });
}

// Add order form submit handler
document.getElementById('orderForm').addEventListener('submit', function(event) {
    event.preventDefault();
    placeOrder(<?php echo $product_id; ?>, parseFloat(document.getElementById('quantity').value));
});

function placeOrder(productId, quantity) {
    // Validate quantity
    if (!quantity || quantity < 1 || quantity > 5) {
        showMessage('Please enter a valid quantity between 1 and 5 kg', 'error');
        return;
    }

    // Disable submit button
    const submitBtn = document.querySelector('#orderForm button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.disabled = true;
    submitBtn.textContent = 'Processing...';

    // Send order request
    fetch('ajax/create_order.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + productId + '&quantity_kg=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage(data.message, 'success');
            // Redirect to orders page after a short delay
            setTimeout(() => {
                window.location.href = data.redirect || 'orders.php';
            }, 1500);
        } else {
            showMessage(data.message || 'Error placing order', 'error');
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('Error placing order. Please try again.', 'error');
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
    });
}

function showMessage(message, type) {
    const messageDiv = document.getElementById('orderMessage');
    messageDiv.textContent = message;
    messageDiv.className = 'message message-' + type;
    messageDiv.style.display = 'block';
    
    // Scroll to message
    messageDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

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
            btn.innerHTML = btn.classList.contains('active') 
                ? '<i class="fas fa-heart"></i> Remove from Wishlist'
                : '<i class="fas fa-heart"></i> Add to Wishlist';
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
.product-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    background: white;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.product-image-container {
    text-align: center;
}

.product-image,
.product-image-placeholder {
    width: 100%;
    max-width: 500px;
    height: auto;
    border-radius: 8px;
}

.product-image-placeholder {
    height: 400px;
    background-color: var(--secondary-color);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 5rem;
}

.product-title {
    font-size: 2rem;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.product-category {
    color: var(--secondary-color);
    margin-bottom: 1rem;
}

.product-price {
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.product-stock {
    color: var(--text-color);
    margin-bottom: 1rem;
}

.product-description {
    margin: 2rem 0;
}

.product-description h3 {
    color: var(--primary-color);
    margin-bottom: 0.5rem;
}

.order-form {
    margin-top: 2rem;
}

.form-help {
    font-size: 0.9rem;
    color: var(--secondary-color);
    margin-left: 0.5rem;
}

.total-price {
    font-size: 1.2rem;
    font-weight: bold;
    margin: 1rem 0;
}

.btn-wishlist {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: none;
    border: 1px solid var(--error-color);
    color: var(--error-color);
    padding: 0.5rem 1rem;
    border-radius: 4px;
    cursor: pointer;
    margin-top: 1rem;
    transition: all 0.3s;
}

.btn-wishlist:hover,
.btn-wishlist.active {
    background-color: var(--error-color);
    color: white;
}

.out-of-stock {
    color: var(--error-color);
    font-weight: bold;
    margin-top: 1rem;
}

.profile-warning {
    background: #fff3cd;
    border: 2px solid #ffc107;
    border-radius: 8px;
    padding: 1.5rem;
    margin: 2rem 0;
    text-align: center;
}

.profile-warning i {
    font-size: 2.5rem;
    color: #ffc107;
    margin-bottom: 0.8rem;
    display: block;
}

.profile-warning p {
    font-size: 1rem;
    color: #856404;
    margin-bottom: 1rem;
}

.btn-warning {
    background-color: #d4a017;
    color: #fff;
    border: none;
    padding: 0.7rem 1.5rem;
    font-size: 1rem;
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    font-weight: 600;
    border-radius: 5px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-warning i {
    font-size: 1.2rem;
    color: #fff;
}

.btn-warning:hover {
    background-color: #b8860b;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

@media (max-width: 768px) {
    .product-details {
        grid-template-columns: 1fr;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>