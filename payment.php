<?php
require_once 'includes/header.php';

if (!isLoggedIn() || isAdmin() || !isset($_GET['order_id'])) {
    header("Location: index.php");
    exit;
}

$order_id = $_GET['order_id'];

// Get order details
$query = "SELECT o.*, p.name as product_name, u.email 
          FROM orders o
          JOIN products p ON o.product_id = p.id
          JOIN users u ON o.user_id = u.id
          WHERE o.id = ? AND o.user_id = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $order_id, $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$order = mysqli_fetch_assoc($result)) {
    header("Location: orders.php");
    exit;
}

// Razorpay Configuration
$razorpay_key_id = "YOUR_RAZORPAY_KEY_ID"; // Replace with your actual key
$razorpay_currency = "INR";
$razorpay_company_name = "HomelyStores";
$razorpay_description = "Payment for order #" . $order_id;

// Convert amount to paise (Razorpay expects amount in smallest currency unit)
$amount_in_paise = $order['total_price'] * 100;
?>

<div class="payment-container">
    <div class="payment-summary">
        <h2>Order Summary</h2>
        
        <div class="order-details">
            <div class="detail-row">
                <span>Order ID:</span>
                <span>#<?php echo $order_id; ?></span>
            </div>
            <div class="detail-row">
                <span>Product:</span>
                <span><?php echo htmlspecialchars($order['product_name']); ?></span>
            </div>
            <div class="detail-row">
                <span>Quantity:</span>
                <span><?php echo $order['quantity_kg']; ?> kg</span>
            </div>
            <div class="detail-row total">
                <span>Total Amount:</span>
                <span>₹<?php echo number_format($order['total_price'], 2); ?></span>
            </div>
        </div>

        <button id="pay-button" class="btn btn-primary">Pay Now</button>
    </div>
</div>

<script>
var options = {
    "key": "<?php echo $razorpay_key_id; ?>",
    "amount": "<?php echo $amount_in_paise; ?>",
    "currency": "<?php echo $razorpay_currency; ?>",
    "name": "<?php echo $razorpay_company_name; ?>",
    "description": "<?php echo $razorpay_description; ?>",
    "order_id": "", // Leave empty, will be filled by server
    "handler": function (response) {
        // Send payment details to server
        fetch('ajax/verify_payment.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'order_id=' + <?php echo $order_id; ?> + 
                  '&payment_id=' + response.razorpay_payment_id + 
                  '&signature=' + response.razorpay_signature
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'orders.php?payment=success';
            } else {
                alert(data.message || 'Payment verification failed');
                window.location.href = 'orders.php?payment=failed';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error processing payment');
            window.location.href = 'orders.php?payment=failed';
        });
    },
    "prefill": {
        "email": "<?php echo htmlspecialchars($order['email']); ?>"
    },
    "theme": {
        "color": "#794628"
    }
};

document.getElementById('pay-button').onclick = function(e) {
    // Create order on server
    fetch('ajax/create_order.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'order_id=' + <?php echo $order_id; ?>
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            options.order_id = data.order_id;
            var rzp = new Razorpay(options);
            rzp.open();
        } else {
            alert(data.message || 'Error creating payment order');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error creating payment order');
    });
    e.preventDefault();
}
</script>

<style>
.payment-container {
    max-width: 600px;
    margin: 2rem auto;
    padding: 2rem;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.payment-summary h2 {
    color: var(--primary-color);
    margin-bottom: 1.5rem;
    text-align: center;
}

.order-details {
    margin-bottom: 2rem;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
    border-bottom: 1px solid #eee;
}

.detail-row.total {
    border-bottom: none;
    font-weight: bold;
    font-size: 1.2rem;
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 2px solid #eee;
}

#pay-button {
    width: 100%;
    padding: 1rem;
    font-size: 1.1rem;
}
</style>

<?php require_once 'includes/footer.php'; ?>