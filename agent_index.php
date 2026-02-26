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


// Handle delete request
if (isset($_GET['delete'])) {
    $property_id = $_GET['delete'];
    // Only allow deleting own properties
    $conn->query("DELETE FROM properties WHERE id='$property_id' AND created_by='{$user['id']}'");
    $_SESSION['manage_success'] = 'Property deleted successfully!';
    header("Location: agent_index.php");
    exit();
}

// Handle availability toggle
if (isset($_GET['toggle'])) {
    $property_id = $_GET['toggle'];
    $conn->query("UPDATE properties SET is_available = NOT is_available WHERE id='$property_id' AND created_by='{$user['id']}'");
    header("Location: agent_index.php");
    exit();
}

// Fetch agent's properties
$properties = $conn->query("SELECT * FROM properties WHERE created_by='{$user['id']}' ORDER BY created_at DESC");

$manage_success = $_SESSION['manage_success'] ?? '';
$create_success = $_SESSION['create_success'] ?? '';
unset($_SESSION['manage_success']);
unset($_SESSION['create_success']);
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UFT-8">
    <meta name="viewpoint" content="width=device-width, inicial-scale=1.0">
    <title>HomePage</title>
    <link rel="stylesheet" href="assets/css/style1.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="assets/css/agent.css?v=<?php echo time(); ?>">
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
            <!--<li><a href="#">Login</a></li>
            <li><a href="#">Sign Up</a></li>
            -->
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

    <div class="content clearfix">
        <?php if (!empty($manage_success) || !empty($create_success)): ?>
            <div class="msg success">
                <?php echo htmlspecialchars($manage_success . $create_success); ?>
            </div>
        <?php endif; ?>
        <div class="main-content">
            <div class="posts-header">
                <h1 class="recent-post-title">
                    <i class="fas fa-th-list"></i> My Property Listings
                </h1>
            </div>
            <?php if ($properties->num_rows > 0): ?>
            <?php while ($property = $properties->fetch_assoc()): ?>

            <!-- POSTS -->
            <div class="post clearfix">
                <?php if (!empty($property['image'])): ?>
                    <img src="assets/images/properties/<?php echo htmlspecialchars($property['image']); ?>" alt="" class="post-image">
                <?php else: ?>
                    <img src="assets/images/image1.jpg" alt="" class="post-image">
                <?php endif; ?>
                
                <div class="post-preview">
                    <h2><a href="property.php?id=<?php echo $property['id']; ?>"><?php echo htmlspecialchars($property['title']); ?></a></h2>
                    <i class="fas fa-map-marker-alt"></i><span><?php echo htmlspecialchars($property['location']); ?></span>&nbsp;
                    <i class="fas fa-tag"></i><span>€<?php echo number_format($property['price'], 2); ?></span>&nbsp;
                    <i class="far fa-calendar"></i><span><?php echo date('M d, Y', strtotime($property['created_at'])); ?></span>&nbsp;
                    <p class="preview-text">
                        <?php echo substr(htmlspecialchars($property['description']), 0, 150) . '...'; ?>
                    </p>

                    <div class="post-card-actions">
                        <a href="property.php?id=<?php echo $property['id']; ?>" class="action-btn view-btn">
                            <i class="fas fa-eye"></i>
                            <span>View</span>
                        </a>
                        <a href="agent_edit.php?id=<?php echo $property['id']; ?>" class="action-btn edit-btn">
                            <i class="fas fa-edit"></i>
                            <span>Edit</span>
                        </a>
                        <a href="agent_index.php?toggle=<?php echo $property['id']; ?>" 
                            class="action-btn availability-btn <?php echo $property['is_available'] ? 'available' : 'unavailable'; ?>">
                            <i class="fas fa-toggle-<?php echo $property['is_available'] ? 'on' : 'off'; ?>"></i>
                            <span><?php echo $property['is_available'] ? 'Available' : 'Unavailable'; ?></span>
                        </a>
                        <a href="agent_index.php?delete=<?php echo $property['id']; ?>" 
                            class="action-btn delete-btn"
                            onclick="return confirm('Are you sure you want to delete this property?');">
                            <i class="fas fa-trash"></i>
                            <span>Delete</span>
                        </a>
                    </div>

                </div>

            </div>
            <?php endwhile; ?>
            <?php else: ?>
            <div style="text-align: center; padding: 60px 20px; color: #999;">
                <i class="fas fa-home" style="font-size: 60px; margin-bottom: 20px;"></i>
                <h3>No properties listed yet</h3>
                <p>Click "New Post" to create your first property listing!</p>
            </div>
            <?php endif; ?>
         <!-- //MAIN POST CONTENT -->
        </div>

        <div class="sidebar">
            <div class="section search">
                <h2 class="section-title">Search</h2>
                <form action="index.php" method="post">
                    <input type="text" name="search-term" class="text-input" placeholder="Search...">
                </form>
            </div>
            <div class="section filters">
                <h2 class="section-title">Filter</h2>
                <ul>
                    <li><a href="#">Shtepi private</a></li>
                    <li><a href="#">Apartament</a></li>
                    <li><a href="#">Truall</a></li>
                    <li><a href="#">Garazhd</a></li>
                    <li><a href="#">Duplex</a></li>
                    <li><a href="#">Garsoniere</a></li>
                </ul>
            </div>
        <!-- //SIDEBAR -->
        </div>




    <!-- //CONTENT -->
    </div>





    <!-- FOOTER -->
    <?php include("footer.php");?>




    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   
   
    <script src="assets/js/scripts.js"></script>
    
    <script src="assets/js/index-scripts.js"></script>
    
</body>
</html>