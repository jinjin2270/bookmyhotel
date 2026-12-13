// public/js/script.js

// ===== PAYMENT METHOD SELECTION =====
function selectPayment(method) {
    // Remove selected class from all options
    document.querySelectorAll('.payment-method-option').forEach(function(el) {
        el.classList.remove('selected');
    });
    
    // Add selected class to clicked option
    const parent = document.querySelector('.payment-method-option input[value="' + method + '"]').closest('.payment-method-option');
    if (parent) {
        parent.classList.add('selected');
    }
    
    // Check the radio button
    document.getElementById('payment_' + method).checked = true;
}

// ===== WISHLIST TOGGLE =====
function toggleWishlist(hotelId, button) {
    fetch('/BookMyHotel-PHP/index.php?page=hotel_toggle_wishlist', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'hotel_id=' + hotelId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (data.action === 'added') {
                button.classList.add('saved');
                button.querySelector('i').style.color = '#dc3545';
            } else {
                button.classList.remove('saved');
                button.querySelector('i').style.color = '';
                
                // If on wishlist page, remove the card
                if (window.location.href.includes('page=wishlist')) {
                    var card = button.closest('.col-md-4');
                    if (card) {
                        card.style.display = 'none';
                        setTimeout(function() {
                            var remaining = document.querySelectorAll('.col-md-4:not([style*="display: none"])');
                            if (remaining.length === 0) {
                                location.reload();
                            }
                        }, 500);
                    }
                }
            }
        }
    })
    .catch(error => console.error('Error:', error));
}

// ===== INITIALIZE PAYMENT METHOD ON PAGE LOAD =====
document.addEventListener('DOMContentLoaded', function() {
    const checked = document.querySelector('input[name="payment_method"]:checked');
    if (checked) {
        selectPayment(checked.value);
    }
});