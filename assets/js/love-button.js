// Love Button Functionality - Simplified

$(document).ready(function() {
    
    // Initialize love buttons
    initializeLoveButtons();
    
    function initializeLoveButtons() {
        // Load saved loved properties from localStorage
        loadLovedProperties();
        
        // Add click event to all love buttons
        $('.love-btn').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const button = $(this);
            const propertyId = button.attr('data-property-id');
            
            if (!propertyId) return;
            
            // Toggle loved state
            toggleLoved(button, propertyId);
        });
    }
    
    function toggleLoved(button, propertyId) {
        if (button.hasClass('loved')) {
            // Unlike
            button.removeClass('loved');
            removeSavedProperty(propertyId);
            showNotification('Removed from saved properties', 'info');
        } else {
            // Like
            button.addClass('loved');
            saveProperty(propertyId);
            showNotification('Added to saved properties', 'success');
            
            // Animate the heart
            button.find('i').addClass('animate-heart');
            setTimeout(() => {
                button.find('i').removeClass('animate-heart');
            }, 600);
        }
    }
    
    function saveProperty(propertyId) {
        let savedProperties = JSON.parse(localStorage.getItem('savedProperties') || '[]');
        if (!savedProperties.includes(propertyId)) {
            savedProperties.push(propertyId);
            localStorage.setItem('savedProperties', JSON.stringify(savedProperties));
        }
    }
    
    function removeSavedProperty(propertyId) {
        let savedProperties = JSON.parse(localStorage.getItem('savedProperties') || '[]');
        savedProperties = savedProperties.filter(id => id !== propertyId);
        localStorage.setItem('savedProperties', JSON.stringify(savedProperties));
    }
    
    function loadLovedProperties() {
        let savedProperties = JSON.parse(localStorage.getItem('savedProperties') || '[]');
        
        savedProperties.forEach(function(propertyId) {
            $(`.love-btn[data-property-id="${propertyId}"]`).addClass('loved');
        });
    }
    
    function showNotification(message, type) {
        // Remove any existing notifications
        $('.love-notification').remove();
        
        // Create notification element
        const notification = $(`
            <div class="love-notification ${type}">
                <i class="fas ${type === 'success' ? 'fa-heart' : 'fa-heart-broken'}"></i>
                <span>${message}</span>
            </div>
        `);
        
        // Add to body
        $('body').append(notification);
        
        // Show notification
        setTimeout(() => {
            notification.addClass('show');
        }, 100);
        
        // Remove after 2.5 seconds
        setTimeout(() => {
            notification.removeClass('show');
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 2500);
    }
    
    // Count and update saved properties count
    function updateSavedCount() {
        let savedProperties = JSON.parse(localStorage.getItem('savedProperties') || '[]');
        const count = savedProperties.length;
        
        // Update saved properties link text if it exists
        const savedLink = $('a:contains("Saved properties")');
        if (savedLink.length && count > 0) {
            savedLink.text(`Saved properties (${count})`);
        }
    }
    
    updateSavedCount();
});
