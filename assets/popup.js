// Wait for DOM to be ready
document.addEventListener('DOMContentLoaded', function() {
    // Show popup after a short delay
    setTimeout(function() {
        var popupOverlay = document.getElementById('cb-popup-overlay');
        if (popupOverlay) {
            popupOverlay.classList.add('show');
        }
    }, 1000);
    
    // Close popup when close button is clicked
    var closeButton = document.querySelector('.cb-popup-close');
    if (closeButton) {
        closeButton.addEventListener('click', function(e) {
            e.preventDefault();
            dismissPopup();
        });
    }
    
    // Close popup when overlay is clicked
    var popupOverlay = document.getElementById('cb-popup-overlay');
    if (popupOverlay) {
        popupOverlay.addEventListener('click', function(e) {
            if (e.target === this) {
                dismissPopup();
            }
        });
    }
    
    // Close popup with escape key
    document.addEventListener('keydown', function(e) {
        var popup = document.getElementById('cb-popup-overlay');
        if (e.keyCode === 27 && popup && popup.classList.contains('show')) {
            dismissPopup();
        }
    });
    
    function dismissPopup() {
        var popupOverlay = document.getElementById('cb-popup-overlay');
        if (!popupOverlay) return;
        
        // Add fade out animation
        popupOverlay.classList.remove('show');
        
        // Remove from DOM after animation
        setTimeout(function() {
            if (popupOverlay && popupOverlay.parentNode) {
                popupOverlay.parentNode.removeChild(popupOverlay);
            }
        }, 300);
        
        // Only set cookie and send AJAX if cookies are enabled
        if (cb_popup_ajax.use_cookies) {
            // Send AJAX request to set cookie using vanilla JS
            var xhr = new XMLHttpRequest();
            xhr.open('POST', cb_popup_ajax.ajax_url, true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            
            var data = 'action=cb_dismiss_popup&nonce=' + encodeURIComponent(cb_popup_ajax.nonce);
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    if (xhr.status === 200) {
                        console.log('Popup dismissed successfully');
                    } else {
                        console.error('Error dismissing popup:', xhr.statusText);
                    }
                }
            };
            
            xhr.send(data);
        } else {
            console.log('Popup dismissed (no cookie stored)');
        }
    }
});