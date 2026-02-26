  // Clear form function
function clearForm() {
    if (confirm('Are you sure you want to clear all fields?')) {
        document.getElementById('propertyForm').reset();
    }
}

// File upload preview - show filename when selected
document.getElementById('image').addEventListener('change', function(e) {
    const fileName = e.target.files[0]?.name || 'Choose image';
    const label = document.querySelector('.file-upload-label span');
    if (label) {
        label.textContent = fileName;
    }
});
 
 // Text editor commands
function execCmd(command, value = null) {
    document.execCommand(command, false, value);
}

// CRITICAL: Before submitting, copy editor content to hidden input
document.getElementById('propertyForm').addEventListener('submit', function(e) {
    const editorContent = document.getElementById('editor').innerHTML;
    document.getElementById('description-input').value = editorContent;
    
    // Debug: log what's being submitted
    console.log('Description being submitted:', editorContent);
});



// Rich Text Editor Functions
function execCmd(command, value = null) {
    document.execCommand(command, false, value);
    document.getElementById('editor').focus();
}

// Insert Image from Upload
function insertImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.execCommand('insertImage', false, e.target.result);
        };
        reader.readAsDataURL(input.files[0]);
    }
}




// File upload preview
document.addEventListener('DOMContentLoaded', function() {
const mainImageInput = document.getElementById('mainImage');
const additionalImagesInput = document.getElementById('additionalImages');

if (mainImageInput) {
    mainImageInput.addEventListener('change', function(e) {
        const fileName = e.target.files[0]?.name || 'Choose main image';
        const label = this.nextElementSibling.querySelector('span');
        label.textContent = fileName;
    });
}

if (additionalImagesInput) {
    additionalImagesInput.addEventListener('change', function(e) {
        const fileCount = e.target.files.length;
        const label = this.nextElementSibling.querySelector('span');
        label.textContent = fileCount > 0 ? `${fileCount} image(s) selected` : 'Choose additional images';
    });
}

// Keyboard shortcuts for editor
document.getElementById('editor').addEventListener('keydown', function(e) {
    if (e.ctrlKey) {
        switch(e.key) {
            case 'b':
                e.preventDefault();
                execCmd('bold');
                break;
            case 'i':
                e.preventDefault();
                execCmd('italic');
                break;
            case 'u':
                e.preventDefault();
                execCmd('underline');
                break;
        }
    }
});
});
