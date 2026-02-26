<?php
session_start();
include "../../connect.php";

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: ../../login.php");
    exit();
}

$email = $_SESSION['email'];
$result = $conn->query("SELECT * FROM users WHERE email='$email'");
$user = $result->fetch_assoc();

// Check if user is admin
if ($user['role'] !== 'Admin') {
    header("Location: ../../index.php");
    exit();
}

// Check if property ID is provided
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$property_id = $_GET['id'];

// Fetch property to edit
$result = $conn->query("SELECT * FROM properties WHERE id='$property_id'");

if ($result->num_rows == 0) {
    $_SESSION['manage_error'] = 'Property not found.';
    header("Location: index.php");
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
    
    // Handle image upload (optional)
    $image = $property['image'];
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../../assets/images/properties/";
        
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
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, inicial-scale=1.0">
    <title>Admin - Edit Post</title>
    <link rel="stylesheet" href="../../assets/css/style1.css">
    <link rel="stylesheet" href="../../assets/css/admin.css?v=<?php echo time(); ?>">
    <script src="https://kit.fontawesome.com/f670640913.js" crossorigin="anonymous"></script>
</head>
<body>
    <header>
        <div class="logo">
            <h1 class="logo-text"><span>In</span>Herit</h1>
        </div>
        <i class="fa-sharp fa-solid fa-bars menu-toggle"></i>
        <ul class="nav">
            <li>
                <a href="#">
                    <i class="fa fa-user"></i>
                    <?php echo htmlspecialchars($user['username']); ?>
                    <i class="fa fa-chevron-down" style="font-size: .8em"></i>
                </a>
                <ul>
                    <li><a href="../../logout.php" class="logout">Logout</a></li>
                </ul>
            </li>
        </ul>
    </header>

    <div class="admin-wrapper">
        <div class="left-sidebar">
            <ul>
                <li><a href="../../index.php">Homepage</a></li>
                <li><a href="index.php">Manage Posts</a></li>
                <li><a href="../users/index.php">Manage Users</a></li>
            </ul>
        </div>
           
        <div class="admin-content">
            <div class="button-group">
                <a href="create.php" class="btn btn-big">Add Post</a>
                <a href="index.php" class="btn btn-big">Manage Posts</a>
            </div>
            <div class="content">
                <h2 class="page-title">Edit Post</h2>
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="editor-wrapper">
                        <div>
                            <input type="text" 
                                   class="text-input" 
                                   name="title" 
                                   id="title" 
                                   value="<?php echo htmlspecialchars($property['title']); ?>" 
                                   placeholder="Enter post title..." 
                                   required>
                        </div>
                        
                        <div>
                            <textarea name="description" 
                                      id="description" 
                                      class="text-input" 
                                      rows="10"
                                      placeholder="Describe the property in detail..." 
                                      required><?php echo htmlspecialchars($property['description']); ?></textarea>
                        </div>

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

                        <?php if (!empty($property['image'])): ?>
                            <div style="margin: 20px 0;">
                                <p style="margin-bottom: 10px; font-weight: 500;">Current Image:</p>
                                <img src="../../assets/images/properties/<?php echo htmlspecialchars($property['image']); ?>" 
                                     style="max-width: 300px; height: auto; border-radius: 5px; border: 1px solid #e5e7eb;">
                            </div>
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="image">Change Image (optional)</label>
                            <div class="file-upload-wrapper">
                                <input type="file" id="image" name="image" accept="image/*">
                                <label for="image" class="file-upload-label">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <span>Choose new image</span>
                                </label>
                            </div>
                            <small style="color: #6b7280;">Leave empty to keep current image</small>
                        </div>

                        <div class="actions">
                            <button type="submit" name="update_property" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Post
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="../../assets/js/scripts.js"></script>
    
    
</body>
</html>
