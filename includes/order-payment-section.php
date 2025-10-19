<?php
// Get order status
$status = $order['status'];

// Show different buttons based on order status
switch($status) {
    case 'pending':
        echo '<div class="alert alert-info">Your order is pending admin approval.</div>';
        break;
    
    case 'payment_pending':
        echo '<button onclick="initiatePayment(' . $order['id'] . ', ' . $order['total_price'] . ')" class="btn btn-primary">
            Pay Now
        </button>';
        break;
    
    case 'rejected':
        echo '<div class="alert alert-danger">Your order has been rejected by admin.</div>';
        break;
    
    case 'paid':
        echo '<div class="alert alert-success">Payment completed. Order is being processed.</div>';
        break;
    
    case 'completed':
        echo '<div class="alert alert-success">Order completed.</div>';
        break;
}
?>

<!-- Add Razorpay script and initialization -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
function initiatePayment(orderId, amount) {
    $.ajax({
        url: '/ajax/initiate_payment.php',
        method: 'POST',
        data: {
            order_id: orderId
        },
        success: function(response) {
            if (response.success) {
                var options = {
                    "key": "<?php echo RAZORPAY_KEY_ID; ?>",
                    "amount": response.amount,
                    "currency": response.currency,
                    "name": "<?php echo RAZORPAY_COMPANY_NAME; ?>",
                    "description": "Order #" + orderId,
                    "order_id": response.order_id,
                    "handler": function (response) {
                        verifyPayment(response.razorpay_payment_id, response.razorpay_order_id, response.razorpay_signature);
                    },
                    "prefill": {
                        "name": "<?php echo $_SESSION['username'] ?? ''; ?>",
                        "email": "<?php echo $_SESSION['email'] ?? ''; ?>"
                    },
                    "theme": {
                        "color": "#8B4513"
                    }
                };
                var rzp = new Razorpay(options);
                rzp.open();
            } else {
                alert(response.message);
            }
        },
        error: function() {
            alert('Error initiating payment');
        }
    });
}

function verifyPayment(paymentId, orderId, signature) {
    $.ajax({
        url: '/ajax/verify_payment.php',
        method: 'POST',
        data: {
            payment_id: paymentId,
            razorpay_order_id: orderId,
            signature: signature
        },
        success: function(response) {
            if (response.success) {
                alert('Payment successful!');
                location.reload();
            } else {
                alert('Payment verification failed: ' + response.message);
            }
        },
        error: function() {
            alert('Error verifying payment');
        }
    });
}
</script>