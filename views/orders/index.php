<?php require_once __DIR__ . '/../../includes/razorpay-config.php'; ?>

<div class="orders-container">
    <h1>My Orders</h1>

    <?php if (empty($orders)): ?>
        <div class="empty-state">
            <i class="fas fa-shopping-bag"></i>
            <p>You haven't placed any orders yet.</p>
            <a href="products.php" class="btn btn-primary">Browse Products</a>
        </div>
    <?php else: ?>
        <div class="orders-list">
            <?php foreach ($orders as $order): ?>
                <div class="order-card">
                    <div class="order-header">
                        <h3>Order #<?php echo $order['id']; ?></h3>
                        <span class="order-date">
                            <?php echo date('M d, Y', strtotime($order['created_at'])); ?>
                        </span>
                    </div>

                    <div class="order-details">
                        <div class="order-info">
                            <p>Product ID: <?php echo $order['product_id']; ?></p>
                            <p>Quantity: <?php echo $order['quantity_kg']; ?> kg</p>
                            <p>Total: ₹<?php echo number_format($order['total_price'], 2); ?></p>
                        </div>

                        <div class="order-status">
                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </div>
                    </div>

                    <div class="order-actions">
                        <?php if ($order['status'] === 'accepted' || $order['status'] === 'payment_pending'): ?>
                            <div class="action-section">
                                <div class="info-message info-success">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Your order has been approved! Click "Pay Now" to complete the payment.</span>
                                </div>
                                <button class="btn btn-primary btn-pay" 
                                        data-order-id="<?php echo $order['id']; ?>" 
                                        data-amount="<?php echo $order['total_price']; ?>">
                                    <i class="fas fa-credit-card"></i> Pay Now
                                </button>
                            </div>
                        <?php elseif ($order['status'] === 'pending'): ?>
                            <div class="info-message info-warning">
                                <i class="fas fa-clock"></i>
                                <span>Your order is waiting for admin approval. You will be notified once it's approved.</span>
                            </div>
                        <?php elseif ($order['status'] === 'paid'): ?>
                            <div class="action-section">
                                <div class="info-message info-success">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Payment completed successfully! Your order is being processed.</span>
                                </div>
                                <a href="/HomelyStores/generate_invoice.php?order_id=<?php echo $order['id']; ?>" 
                                   class="btn btn-secondary btn-small" 
                                   target="_blank">
                                    <i class="fas fa-download"></i> Download Invoice
                                </a>
                            </div>
                        <?php elseif ($order['status'] === 'completed'): ?>
                            <div class="action-section">
                                <div class="info-message info-success">
                                    <i class="fas fa-check-double"></i>
                                    <span>Order delivered successfully! Thank you for shopping with us.</span>
                                </div>
                                <a href="/HomelyStores/generate_invoice.php?order_id=<?php echo $order['id']; ?>" 
                                   class="btn btn-secondary btn-small" 
                                   target="_blank">
                                    <i class="fas fa-download"></i> Download Invoice
                                </a>
                            </div>
                        <?php elseif ($order['status'] === 'rejected'): ?>
                            <div class="info-message info-error">
                                <i class="fas fa-times-circle"></i>
                                <span>Sorry, your order was rejected. Please contact support for more information.</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.orders-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 2rem;
}

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.empty-state i {
    font-size: 4rem;
    color: var(--secondary-color);
    margin-bottom: 1rem;
}

.order-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    padding: 1.5rem;
    margin-bottom: 1rem;
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--border-color);
}

.order-date {
    color: var(--text-muted);
    font-size: 0.9rem;
}

.order-details {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.order-info p {
    margin: 0.5rem 0;
    color: var(--text-color);
}

.status-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 1rem;
    font-size: 0.9rem;
    font-weight: 500;
}

.status-pending {
    background: var(--warning-bg);
    color: var(--warning-color);
}

.status-completed {
    background: var(--success-bg);
    color: var(--success-color);
}

.status-rejected {
    background: var(--error-bg);
    color: var(--error-color);
}

.order-actions {
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px solid var(--border-color);
}

.action-section {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.info-message {
    padding: 1rem;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.95rem;
    line-height: 1.5;
}

.info-message i {
    font-size: 1.25rem;
    flex-shrink: 0;
}

.info-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.info-warning {
    background: #fff3cd;
    color: #856404;
    border: 1px solid #ffeeba;
}

.info-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.btn-pay {
    align-self: flex-start;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-small {
    padding: 0.5rem 1rem;
    font-size: 0.9rem;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    align-self: flex-start;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
    text-decoration: none;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.btn-secondary:hover {
    background-color: #5a6268;
}

@media (max-width: 768px) {
    .orders-container {
        padding: 1rem;
    }

    .order-header,
    .order-details {
        flex-direction: column;
        text-align: center;
    }

    .order-date,
    .order-status {
        margin-top: 0.5rem;
    }

    .order-actions,
    .action-section {
        text-align: left;
    }
    
    .btn-pay,
    .btn-small {
        width: 100%;
        justify-content: center;
    }
    
    .info-message {
        font-size: 0.9rem;
    }
}
</style>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const payButtons = document.querySelectorAll('.btn-pay');
    
    payButtons.forEach(button => {
        button.addEventListener('click', function() {
            const orderId = this.dataset.orderId;
            const amount = this.dataset.amount;
            
            // Create Razorpay order
            fetch('/HomelyStores/ajax/initiate_payment.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'order_id=' + orderId
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok: ' + response.statusText);
                }
                return response.json();
            })
            .then(data => {
                console.log('Response:', data);
                if (data.success) {
                    // Open Razorpay checkout
                    const options = {
                        key: '<?php echo RAZORPAY_KEY_ID; ?>',
                        amount: data.amount,
                        currency: data.currency,
                        name: 'HomelyStores',
                        description: 'Order #' + orderId,
                        order_id: data.order_id,
                        handler: function(response) {
                            verifyPayment(response.razorpay_payment_id, response.razorpay_order_id, response.razorpay_signature);
                        },
                        prefill: {
                            name: '<?php echo $_SESSION['username'] ?? ''; ?>',
                            email: '<?php echo $_SESSION['email'] ?? ''; ?>'
                        },
                        theme: {
                            color: '#8B4513'
                        }
                    };
                    
                    const rzp = new Razorpay(options);
                    rzp.open();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error initiating payment: ' + error.message);
            });
        });
    });
    
    function verifyPayment(paymentId, razorpayOrderId, signature) {
        fetch('/HomelyStores/ajax/verify_payment.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'payment_id=' + paymentId + '&razorpay_order_id=' + razorpayOrderId + '&signature=' + signature
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Payment successful!');
                location.reload();
            } else {
                alert('Payment verification failed: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error verifying payment');
        });
    }
});
</script>