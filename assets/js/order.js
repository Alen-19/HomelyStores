document.addEventListener('DOMContentLoaded', function() {
    // Make functions available globally
    window.placeOrder = function(productId, quantity) {
        // Basic validation
        if (quantity <= 0 || quantity > 5) {
            showMessage('Please select a quantity between 1 and 5 kg', 'error');
            return;
        }

        $.ajax({
            url: '/HomelyStores/ajax/create_order.php',
            method: 'POST',
            data: {
                product_id: productId,
                quantity_kg: quantity
            },
            success: function(response) {
                if (response.success) {
                    showMessage(response.message, 'success');
                    if (response.redirect) {
                        setTimeout(function() {
                            window.location.href = response.redirect;
                        }, 2000);
                    }
                } else {
                    showMessage('Error: ' + response.message, 'error');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error details:', xhr.responseText);
                showMessage('Error occurred while placing the order. Please try again.', 'error');
            }
        });
    };

    window.showMessage = function(message, type) {
        const messageDiv = $('#orderMessage');
        messageDiv.removeClass('message-success message-error')
                 .addClass('message-' + type)
                 .html(message)
                 .show();
    };
});