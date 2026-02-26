<?php
session_start();
include "connect.php";

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

// Fetch current user data
$result = $conn->query("SELECT * FROM users WHERE email='$email'");
$user = $result->fetch_assoc();

if ($user['role'] !== 'Agent') {
    header("Location: index.php");
    exit();
}


// Handle form submission
if (isset($_POST['create_property'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $property_type = $_POST['property_type'];
    $listing_type = $_POST['listing_type'];
    $price = $_POST['price'];
    $location = $_POST['location'];
    $area = $_POST['area'];
    $rooms = $_POST['rooms'];
    $created_by = $user['id'];

    // Debug: Check if description is coming through
    error_log("Description received: " . $description);
    
   // Handle image upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "assets/images/properties/";
        
        // Create directory if it doesn't exist
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $image = basename($_FILES['image']['name']);
        $target_file = $target_dir . time() . '_' . $image;
        
        // Debug
        error_log("Uploading to: " . $target_file);
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image = time() . '_' . $image;
            error_log("Image uploaded successfully: " . $image);
        } else {
            $image = '';
            error_log("Image upload failed");
        }
    } else {
        error_log("No image uploaded or error: " . ($_FILES['image']['error'] ?? 'no file'));
    }
    
    // Insert into database
    $conn->query("INSERT INTO properties (title, description, property_type, listing_type, price, location, area, rooms, image, created_by) 
                  VALUES ('$title', '$description', '$property_type', '$listing_type', '$price', '$location', '$area', '$rooms', '$image', '$created_by')");
    
    $_SESSION['create_success'] = 'Property listing created successfully!';
    header("Location: agent_index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Post - InHerit</title>
    <link rel="stylesheet" href="assets/css/style1.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="assets/css/agent.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="create-enhanced.css">
    <!--Font Awesome-->
    <script src="https://kit.fontawesome.com/f670640913.js" crossorigin="anonymous"></script>
</head>
<body>
    <header>
        <div class="logo">
            <h1 class="logo-text"><span>In</span>Herit</h1>
        </div>
        <i class="fa-sharp fa-solid fa-bars menu-toggle"></i>
        <ul class="nav">
            <li><a href="index.php">Homepage</a></li>
            <li><a href="agent_index.php">My posts</a></li>
            <li><a href="agent_create.php">New post</a></li>
            <li>
                <a href="#">
                    <i class="fa fa-user"></i>
                    <?php echo htmlspecialchars($user['username']); ?>
                    <i class="fa fa-chevron-down" style="font-size: .8em"></i>
                </a>
                <ul>
                    <li><a href="logout.php" class="logout">Logout</a></li>
                </ul>
            </li>
        </ul>
    </header>

    <div class="content">
        <div class="create-post-container">
            <h2 class="page-title">
                <i class="fas fa-plus-circle"></i> Create New Property Listing
            </h2>
            
            <form action="" method="POST" enctype="multipart/form-data" id="propertyForm">
                <div class="form-cl">
                    <!-- Left Column -->
                    <div class="form-column">
                        <div class="form-section">
                            <h3 class="section-title">
                                <i class="fas fa-info-circle"></i> Basic Information
                            </h3>
                            
                            <div class="form-group">
                                <label for="title">Property Title *</label>
                                <input type="text" class="text-input" name="title" id="title" placeholder="e.g., Spacious 3-Bedroom Apartment in Tirana Center" required>
                            </div>

                            <div class="form-group">
                                <h3 class="section-title">
                                    <i class="fas fa-file-alt"></i> Property Description
                                </h3>
                                
                                <textarea name="description" 
                                          id="description" 
                                          class="text-inputt" 
                                          rows="10"
                                          placeholder="Describe the property in detail..." 
                                          required></textarea>
                            </div>
                            
                            
                            
                        </div>

                        <div class="form-section">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="property_type">Property Type *</label>
                                    <select name="property_type" id="property_type" class="text-input" required>
                                        <option value="">-- Select Property Type --</option>
                                        <option value="Shtepi private">Shtepi private</option>                                            
                                        <option value="Apartament">Apartament</option>
                                        <option value="Truall">Truall</option>
                                        <option value="Garazhd">Garazhd</option>
                                        <option value="Duplex">Duplex</option>
                                        <option value="Garsionere">Garsionere</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="listing_type">Listing Type *</label>
                                    <select name="listing_type" id="listing_type" class="text-input" required>                                            
                                        <option value="">-- Select --</option>
                                        <option value="Sale">For Sale</option>
                                        <option value="Rent">For Rent</option>
                                    </select>
                                </div>
                            </div>   

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="price">Price (€) *</label>
                                    <input type="number" class="text-input" name="price" id="price"  placeholder="150000" required>
                                </div>

                                <div class="form-group">
                                    <label for="location">Location *</label>
                                    <input type="text" class="text-input" name="location" id="location" placeholder="e.g., Blloku, Tirana" required>
                                </div>
                                    
                            </div>

                            <div class="form-row">                          
                                <div class="form-group">
                                    <label for="area">Area (m²)</label>
                                    <input type="number" class="text-input" name="area" id="area" placeholder="120" min="0">
                                </div>

                                <div class="form-group">
                                    <label for="rooms">Rooms</label>
                                    <input type="text" class="text-input" name="rooms" id="rooms" placeholder="e.g., 3+1">
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3 class="section-title">
                                <i class="fas fa-camera"></i> Property Images
                            </h3>
                            
                            <div class="form-group">
                                <label for="mainImage">Image *</label>
                                <div class="file-upload-wrapper">
                                    <input type="file" 
                                           id="image" 
                                           name="image" 
                                           accept="image/*"
                                           required>
                                    <label for="image" class="file-upload-label">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span>Choose image</span>
                                    </label>
                                </div>
                                <!--<small class="form-hint">Recommended: High quality image, min 1200x800px</small>-->
                            </div>

                        </div>
                    </div>


                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="clearForm()">
                        <i class="fas fa-times"></i> Clear Form
                    </button>
                    <!--<button type="button" class="btn btn-draft">
                        <i class="fas fa-save"></i> Save as Draft
                    </button>-->
                    <button type="submit" name="create_property" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Publish Post
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- FOOTER -->
    <?php include("footer.php");?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <script src="assets/js/scripts.js"></script>

    <script src="assets/js/create-scripts.js"></script>
    
</body>
</html>
