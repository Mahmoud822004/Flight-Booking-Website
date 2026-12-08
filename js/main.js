$(document).ready(function() {
    // Initialize jQueryUI dialogs if needed
    // Example: $("#dialog").dialog();

    // Add any custom interactivity here
    // For example, form validations, AJAX calls, etc.

    // Example: Confirm flight cancellation
    $('form[action*="cancel_flight"]').on('submit', function(e) {
        if (!confirm('Are you sure you want to cancel this flight? This will refund all passengers.')) {
            e.preventDefault();
        }
    });

    // Example: Confirm booking
    $('form[action*="book_flight"]').on('submit', function(e) {
        var paymentMethod = $(this).find('select[name="payment_method"]').val();
        if (paymentMethod === 'cash') {
            alert('Cash payment is not implemented. Please use account balance.');
            e.preventDefault();
        } else {
            if (!confirm('Confirm booking? Fees will be deducted from your account.')) {
                e.preventDefault();
            }
        }
    });
});
