<?php
session_start();
include "connect.php";

// Check if property ID is provided
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$property_id = $_GET['id'];

// Fetch property details with agent info
$result = $conn->query("SELECT p.*, u.username as agent_name, u.email as agent_email 
                        FROM properties p 
                        JOIN users u ON p.created_by = u.id 
                        WHERE p.id='$property_id'");

if ($result->num_rows == 0) {
    header("Location: index.php");
    exit();
}

$property = $result->fetch_assoc();

// Check if user is logged in
$is_logged_in = isset($_SESSION['email']);
$user = null;

if ($is_logged_in) {
    $email = $_SESSION['email'];
    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, inicial-scale=1.0">
    <title>View Property</title>
    <link rel="stylesheet" href="assets/css/style1.css">
    <link rel="stylesheet" href="assets/css/property.css?v=<?php echo time(); ?>">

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
            <?php if ($is_logged_in): ?>
                <?php if ($user['role'] === 'Admin'): ?>
                    <li><a href="admin/users/index.php">Admin Panel</a></li>
                <?php elseif ($user['role'] === 'Agent'): ?>
                    <li><a href="agent_index.php">My Posts</a></li>
                    <li><a href="agent_create.php">New Post</a></li>
                <?php else: ?>
                    <li><a href="edit_user.php">Edit Profile</a></li>
                <?php endif; ?>
                
                <li>
                    <a href="#">
                        <i class="fa fa-user"></i>
                        <?php echo htmlspecialchars($user['username']); ?>
                        <i class="fa fa-chevron-down" style="font-size: .8em"></i>
                    </a>
                    <ul>
                        <?php if ($user['role'] === 'User'): ?>
                            <li><a href="#">Saved properties</a></li>
                        <?php endif; ?>
                        <li><a href="logout.php" class="logout">Logout</a></li>
                    </ul>
                </li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="signup.php">Sign Up</a></li>
            <?php endif; ?>
            
        </ul>
    </header>

        <section class="view-property">
        <div class="details">
            <div class="thumb">
                 <div class="big-image">
                    <?php if (!empty($property['image'])): ?>
                        <img src="assets/images/properties/<?php echo htmlspecialchars($property['image']); ?>" alt="Property image" id="image">
                    <?php else: ?>
                        <img src="assets/images/image1.jpg" alt="Property image" id="image">
                    <?php endif; ?>
                </div>
                <div class="small-images">
                    <img src="assets/images/properties/<?php echo htmlspecialchars($property['image']); ?>" alt="House exterior" id="image">
                    <img src="assets/images/hall-img-1.webp" alt="Hall">
                    <img src="assets/images/kitchen-img-1.webp" alt="Kitchen">
                    <img src="assets/images/bathroom-img-1.webp" alt="Bathroom">
                </div>
            </div>
            
            <h3 class="name"><?php echo htmlspecialchars($property['title']); ?></h3>
            <p class="location"><i class="fas fa-map-marker-alt"></i><span><?php echo htmlspecialchars($property['location']); ?></span></p>
            
            <div class="info">
                <p><i class="fas fa-tag"></i><span>€<?php echo number_format($property['price'], 2); ?></span></p>
                <p><i class="fas fa-user"></i><span><?php echo htmlspecialchars($property['agent_name']); ?></span></p>
                <p><i class="fas fa-building"></i><span><?php echo htmlspecialchars($property['property_type']); ?></span></p>
                <p><i class="fas fa-house"></i><span><?php echo htmlspecialchars($property['listing_type']); ?></span></p>
                <p><i class="fas fa-calendar"></i><span><?php echo date('M d, Y', strtotime($property['created_at'])); ?></span></p>
            </div>
            
            <h3 class="title">Details</h3>
            <div class="flex">
                <div class="box">
                    <?php if (!empty($property['rooms'])): ?>
                        <p><i class="fas fa-door-open"></i>Rooms: <span><?php echo htmlspecialchars($property['rooms']); ?></span></p>
                    <?php endif; ?>
                    <?php if (!empty($property['area'])): ?>
                        <p><i class="fas fa-ruler-combined"></i>Area: <span><?php echo htmlspecialchars($property['area']); ?> m²</span></p>
                    <?php endif; ?>
                    <p><i class="fas fa-home"></i>Type: <span><?php echo htmlspecialchars($property['property_type']); ?></span></p>
                    <p><i class="fas fa-handshake"></i>Listing: <span><?php echo htmlspecialchars($property['listing_type']); ?></span></p>
                </div>
            </div>
            
            <h3 class="title">Description</h3>
            <p class="description"><?php echo nl2br(htmlspecialchars($property['description'])); ?></p>
            
            <?php if ($is_logged_in && $user['role'] === 'User'): ?>
                <form action="" method="post">
                    <input type="submit" value="Save Property" name="save" class="btn btn-big">
                </form>
            <?php endif; ?>
        </div>
    </section>

    <!-- view property section ends -->



    <!-- FOOTER -->
    
    <?php include("footer.php");?>


    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   
    <script src="assets/js/scripts.js"></script>
    
    
</body>
</html>