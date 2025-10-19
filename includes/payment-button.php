<button onclick="processPayment(<?php echo $order['id']; ?>, <?php echo $order['total_price']; ?>)" 
        class="btn btn-primary payment-button" 
        <?php echo $order['status'] !== 'payment_pending' ? 'disabled' : ''; ?>>
    Pay Now
</button>

<!-- Add these scripts in your page -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="/assets/js/razorpay.js"></script>
<script>
function processPayment(orderId, amount) {
    $.ajax({
        url: '/ajax/create_order.php',
        method: 'POST',
        data: {
            order_id: orderId
        },
        success: function(response) {
            if (response.success) {
                initializeRazorpay(response.order_id, amount);
            } else {
                showError('Error creating payment: ' + response.message);
            }
        },
        error: function() {
            showError('Error occurred while creating payment');
        }
    });
}