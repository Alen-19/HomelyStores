function initializeRazorpay(orderId, totalAmount, callback) {
    var options = {
        "key": "<?php echo RAZORPAY_KEY_ID; ?>",
        "amount": totalAmount * 100, // Amount in paise
        "currency": "INR",
        "name": "<?php echo RAZORPAY_COMPANY_NAME; ?>",
        "description": "<?php echo RAZORPAY_DESCRIPTION; ?>",
        "order_id": orderId,
        "handler": function (response) {
            // Handle the success payment
            verifyPayment(response.razorpay_payment_id, response.razorpay_order_id, response.razorpay_signature);
        },
        "prefill": {
            "name": "<?php echo isset($_SESSION['username']) ? $_SESSION['username'] : ''; ?>",
            "email": "<?php echo isset($_SESSION['email']) ? $_SESSION['email'] : ''; ?>"
        },
        "theme": {
            "color": "#F37254"
        }
    };

    var rzp = new Razorpay(options);
    rzp.open();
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
                showSuccess('Payment successful! Your order has been confirmed.');
                // Refresh the page or update UI as needed
                setTimeout(function() {
                    window.location.href = '/orders.php';
                }, 2000);
            } else {
                showError('Payment verification failed: ' + response.message);
            }
        },
        error: function() {
            showError('Error occurred while verifying payment');
        }
    });
}

function showSuccess(message) {
    // Implement your success message UI
    alert(message);
}

function showError(message) {
    // Implement your error message UI
    alert(message);
}