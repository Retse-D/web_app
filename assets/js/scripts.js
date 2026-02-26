$(document).ready(function(){
    $('.menu-toggle').on('click',function(){
        $('.nav').toggleClass('showing');
         $('.nav ul').toggleClass('showing');
    });
});
$('.post-wrapper').slick({
  slidesToShow: 3,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 2000,
  nextArrow: $('.next'),
  prevArrow: $('.prev'),
  responsive: [
    {
      breakpoint: 1024,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 3,
        infinite: true,
        dots: true
      }
    },
    {
      breakpoint: 750,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 2
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1
      }
    }
    // You can unslick at a given breakpoint now by adding:
    // settings: "unslick"
    // instead of a settings object
  ]
});
 /*// Function to change main image when thumbnail is clicked
        function changeImage(element) {
            const mainImage = document.getElementById('mainImage');
            mainImage.src = element.src;
            mainImage.alt = element.alt;
            
            // Add a smooth fade effect
            mainImage.style.opacity = '0';
            setTimeout(() => {
                mainImage.style.opacity = '1';
            }, 100);
        }
        
        // Add smooth transition to main image
        document.addEventListener('DOMContentLoaded', function() {
            const mainImage = document.getElementById('mainImage');
            mainImage.style.transition = 'opacity 0.3s ease';
        });*/
document.querySelectorAll('.view-property .details .thumb .small-images img').forEach(images =>{
   images.onclick = () =>{
      src = images.getAttribute('src');
      document.querySelector('.view-property .details .thumb .big-image img').src = src;
   }
});
// File upload preview - show filename when selected
document.getElementById('image').addEventListener('change', function(e) {
    const fileName = e.target.files[0]?.name || 'Choose new image';
    const label = document.querySelector('.file-upload-label span');
    if (label) {
        label.textContent = fileName;
    }
});


// Initialize editor variables
const editor = document.getElementById('editor');
const titleInput = document.getElementById('postTitle');
const charCount = document.getElementById('charCount');


// Update character count
editor.addEventListener('input', () => {
const text = editor.innerText;
charCount.textContent = `${text.length} characters`;
});

// Execute formatting command
function execCmd(command, value = null) {
  document.execCommand(command, false, value);
  editor.focus();
}

// Add hyperlink
function addLink() {
  const url = prompt('Enter the URL:');
  if (url) {
    execCmd('createLink', url);
  }
}
// Insert image
function insertImage(input) {
  const file = input.files[0];
  if (file && file.type.startsWith('image/')) {
    const reader = new FileReader();
                
    reader.onload = function(e) {
      const img = document.createElement('img');
      img.src = e.target.result;
      img.style.maxWidth = '100%';
      img.style.height = 'auto';
      img.style.borderRadius = '8px';
      img.style.margin = '10px 0';
                    
    // Insert image at cursor position
        const selection = window.getSelection();
        if (selection.rangeCount > 0) {
          const range = selection.getRangeAt(0);
          range.deleteContents();
          range.insertNode(img);
                          
      // Move cursor after image
          range.setStartAfter(img);
          range.setEndAfter(img);
          selection.removeAllRanges();
          selection.addRange(range);
        } else {
          editor.appendChild(img);
        }
                    
        editor.focus();
};
                
  reader.readAsDataURL(file);
  } else {
      alert('Please select a valid image file!');
}
            
// Reset input
    input.value = '';
}
        

// Clear editor
function clearEditor() {
  if (confirm('Are you sure you want to clear all content?')) {
    editor.innerHTML = '';
    titleInput.value = '';
    charCount.textContent = '0 characters';
  }
}

// Publish post
function publishPost() {
  const title = titleInput.value.trim();
  const content = editor.innerHTML.trim();

if (!title) {
  alert('Please enter a post title!');
  titleInput.focus();
  return;
}

if (!content || editor.innerText.trim() === '') {
  alert('Please write some content!');
  editor.focus();
  return;
}

// Create post object
const post = {
  title: title,
  content: content,
  plainText: editor.innerText,
  timestamp: new Date().toISOString(),
  wordCount: editor.innerText.split(/\s+/).filter(w => w).length
};

// Here you would typically send this to your server
    console.log('Publishing post:', post);

// For demo purposes, save to localStorage
  savePost(post);

  alert('Post published successfully! ✅\n\nCheck the console for post data.');
}

// Save post to localStorage
function savePost(post) {
  let posts = JSON.parse(localStorage.getItem('posts') || '[]');
  posts.unshift(post);
  localStorage.setItem('posts', JSON.stringify(posts));
}

// Load saved posts (for demo)
function loadPosts() {
  const posts = JSON.parse(localStorage.getItem('posts') || '[]');
  console.log('Saved posts:', posts);
  return posts;
}

// Keyboard shortcuts
document.addEventListener('keydown', (e) => {
if (e.ctrlKey || e.metaKey) {
  switch(e.key.toLowerCase()) {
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

// Prevent drag and drop of images (optional, can be removed if you want image support)
  editor.addEventListener('drop', (e) => {
  e.preventDefault();
  });

// Log on page load
  console.log('Text Editor initialized! 📝');
  console.log('Saved posts:', loadPosts().length);