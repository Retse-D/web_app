// Posts Management JavaScript

document.addEventListener('DOMContentLoaded', function() {
    
    // Handle edit button clicks
    const editButtons = document.querySelectorAll('.edit-btn');
    editButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const postCard = this.closest('.post-card');
            const postTitle = postCard.querySelector('h2').textContent;
            alert(`Editing: ${postTitle}\n\nThis would redirect to the edit page.`);
            // window.location.href = 'create.html?edit=post_id';
        });
    });
    
    // Handle availability toggle buttons
    const availabilityButtons = document.querySelectorAll('.availability-btn');
    availabilityButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const currentStatus = this.getAttribute('data-status');
            toggleAvailability(this, currentStatus);
        });
    });
    
    // Handle delete button clicks
    const deleteButtons = document.querySelectorAll('.delete-btn');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            handleDelete(this);
        });
    });
});

function toggleAvailability(button, currentStatus) {
    const postCard = button.closest('.post-card');
    const statusBadge = postCard.querySelector('.post-status-badge');
    const postTitle = postCard.querySelector('h2').textContent;
    
    let newStatus, newClass, newIcon, newText, newBtnIcon, newBtnText;
    
    if (currentStatus === 'available') {
        // Ask user what to change to
        const choice = confirm(`Mark "${postTitle}" as SOLD?\n\nClick OK for SOLD or Cancel for UNAVAILABLE`);
        if (choice) {
            newStatus = 'sold';
            newClass = 'sold';
            newIcon = 'fa-times-circle';
            newText = 'Sold';
            newBtnIcon = 'fa-times-circle';
            newBtnText = 'Sold';
        } else {
            newStatus = 'unavailable';
            newClass = 'unavailable';
            newIcon = 'fa-exclamation-circle';
            newText = 'Unavailable';
            newBtnIcon = 'fa-toggle-off';
            newBtnText = 'Unavailable';
        }
    } else {
        // If sold or unavailable, change back to available
        newStatus = 'available';
        newClass = 'available';
        newIcon = 'fa-check-circle';
        newText = 'Available';
        newBtnIcon = 'fa-toggle-on';
        newBtnText = 'Available';
    }
    
    // Update badge
    statusBadge.className = `post-status-badge ${newClass}`;
    statusBadge.innerHTML = `<i class="fas ${newIcon}"></i> ${newText}`;
    
    // Update button
    button.setAttribute('data-status', newStatus);
    button.innerHTML = `<i class="fas ${newBtnIcon}"></i><span>${newBtnText}</span>`;
    
    showNotification(`Status changed to: ${newText}`, 'success');
}

function handleDelete(element) {
    const postCard = element.closest('.post-card');
    const postTitle = postCard.querySelector('h2').textContent;
    
    if (confirm(`Are you sure you want to delete "${postTitle}"?\n\nThis action cannot be undone.`)) {
        // Add fade out animation
        postCard.style.transition = 'opacity 0.3s, transform 0.3s';
        postCard.style.opacity = '0';
        postCard.style.transform = 'scale(0.95)';
        
        setTimeout(() => {
            postCard.remove();
            updatePostCount();
            showNotification('Post deleted successfully', 'success');
        }, 300);
    }
}


