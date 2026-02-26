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

// Check if property ID is provided
if (!isset($_GET['id'])) {
    header("Location: agent_index.php");
    exit();
}

$property_id = $_GET['id'];

// Fetch property to edit - make sure it belongs to this agent
$result = $conn->query("SELECT * FROM properties WHERE id='$property_id' AND created_by='{$user['id']}'");

if ($result->num_rows == 0) {
    $_SESSION['manage_error'] = 'Property not found or you do not have permission to edit it.';
    header("Location: agent_index.php");
    exit();
}

$property = $result->fetch_assoc();

// Handle form submission
if (isset($_POST['update_property'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $property_type = $_POST['property_type'];
    $listing_type = $_POST['listing_type'];
    $price = $_POST['price'];
    $location = $_POST['location'];
    $area = $_POST['area'];
    $rooms = $_POST['rooms'];
    
    // Handle image upload (optional - only if new image is uploaded)
    $image = $property['image']; // Keep existing image by default
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "assets/images/properties/";
        
        // Create directory if it doesn't exist
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $new_image = basename($_FILES['image']['name']);
        $target_file = $target_dir . time() . '_' . $new_image;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            // Delete old image if it exists
            if (!empty($property['image']) && file_exists($target_dir . $property['image'])) {
                unlink($target_dir . $property['image']);
            }
            $image = time() . '_' . $new_image;
        }
    }
    
    // Update database
    $conn->query("UPDATE properties SET 
                  title='$title', 
                  description='$description', 
                  property_type='$property_type', 
                  listing_type='$listing_type', 
                  price='$price', 
                  location='$location', 
                  area='$area', 
                  rooms='$rooms', 
                  image='$image' 
                  WHERE id='$property_id'");
    
    $_SESSION['manage_success'] = 'Property updated successfully!';
    header("Location: agent_index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Property - InHerit</title>
    <link rel="stylesheet" href="assets/css/style1.css">
    <link rel="stylesheet" href="assets/css/agent.css?v=<?php echo time(); ?>">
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
                <i class="fas fa-edit"></i> Edit Property Listing
            </h2>
            
            <form action="" method="POST" enctype="multipart/form-data" id="propertyForm">
                <div class="form-cl">
                    <div class="form-column">
                        <div class="form-section">
                            <h3 class="section-title">
                                <i class="fas fa-info-circle"></i> Basic Information
                            </h3>
                            
                            <div class="form-group">
                                <label for="title">Property Title *</label>
                                <input type="text" 
                                       class="text-input" 
                                       name="title" 
                                       id="title" 
                                       value="<?php echo htmlspecialchars($property['title']); ?>" 
                                       placeholder="e.g., Spacious 3-Bedroom Apartment in Tirana Center" 
                                       required>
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
                                          required><?php echo htmlspecialchars($property['description']); ?></textarea>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="property_type">Property Type *</label>
                                    <select name="property_type" id="property_type" class="text-input" required>
                                        <option value="">-- Select Property Type --</option>
                                        <option value="Shtepi private" <?php echo $property['property_type'] == 'Shtepi private' ? 'selected' : ''; ?>>Shtepi private</option>
                                        <option value="Apartament" <?php echo $property['property_type'] == 'Apartament' ? 'selected' : ''; ?>>Apartament</option>
                                        <option value="Truall" <?php echo $property['property_type'] == 'Truall' ? 'selected' : ''; ?>>Truall</option>
                                        <option value="Garazhd" <?php echo $property['property_type'] == 'Garazhd' ? 'selected' : ''; ?>>Garazhd</option>
                                        <option value="Duplex" <?php echo $property['property_type'] == 'Duplex' ? 'selected' : ''; ?>>Duplex</option>
                                        <option value="Garsionere" <?php echo $property['property_type'] == 'Garsionere' ? 'selected' : ''; ?>>Garsionere</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="listing_type">Listing Type *</label>
                                    <select name="listing_type" id="listing_type" class="text-input" required>                                            
                                        <option value="">-- Select --</option>
                                        <option value="Sale" <?php echo $property['listing_type'] == 'Sale' ? 'selected' : ''; ?>>For Sale</option>
                                        <option value="Rent" <?php echo $property['listing_type'] == 'Rent' ? 'selected' : ''; ?>>For Rent</option>
                                    </select>
                                </div>
                            </div>   

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="price">Price (€) *</label>
                                    <input type="number" 
                                           class="text-input" 
                                           name="price" 
                                           id="price" 
                                           value="<?php echo htmlspecialchars($property['price']); ?>" 
                                           placeholder="150000" 
                                           required>
                                </div>

                                <div class="form-group">
                                    <label for="location">Location *</label>
                                    <input type="text" 
                                           class="text-input" 
                                           name="location" 
                                           id="location" 
                                           value="<?php echo htmlspecialchars($property['location']); ?>" 
                                           placeholder="e.g., Blloku, Tirana" 
                                           required>
                                </div>
                            </div>

                            <div class="form-row">                          
                                <div class="form-group">
                                    <label for="area">Area (m²)</label>
                                    <input type="number" 
                                           class="text-input" 
                                           name="area" 
                                           id="area" 
                                           value="<?php echo htmlspecialchars($property['area']); ?>" 
                                           placeholder="120" 
                                           min="0">
                                </div>

                                <div class="form-group">
                                    <label for="rooms">Rooms</label>
                                    <input type="text" 
                                           class="text-input" 
                                           name="rooms" 
                                           id="rooms" 
                                           value="<?php echo htmlspecialchars($property['rooms']); ?>" 
                                           placeholder="e.g., 3+1">
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3 class="section-title">
                                <i class="fas fa-camera"></i> Property Image
                            </h3>
                            
                            <?php if (!empty($property['image'])): ?>
                                <div class="current-image" style="margin-bottom: 15px;">
                                    <p style="margin-bottom: 10px; color: #6b7280; font-size: 0.9em;">Current Image:</p>
                                    <img src="assets/images/properties/<?php echo htmlspecialchars($property['image']); ?>" 
                                         alt="Current property image" 
                                         style="max-width: 300px; height: auto; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                </div>
                            <?php endif; ?>
                            
                            <div class="form-group">
                                <label for="image">Change Image (optional)</label>
                                <div class="file-upload-wrapper">
                                    <input type="file" 
                                           id="image" 
                                           name="image" 
                                           accept="image/*">
                                    <label for="image" class="file-upload-label">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span>Choose new image</span>
                                    </label>
                                </div>
                                <small class="form-hint">Leave empty to keep current image</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="agent_index.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="submit" name="update_property" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Property
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- FOOTER -->
    <?php include("footer.php");?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="assets/js/scripts.js"></script>
    
    
</body>
</html>
