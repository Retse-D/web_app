<?php
session_start();
include "connect.php";

// Check if user is logged in
$is_logged_in = isset($_SESSION['email']);
$user = null;

if ($is_logged_in) {
    $email = $_SESSION['email'];
    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $result->fetch_assoc();
}

// Fetch all available properties
$properties = $conn->query("SELECT p.*, u.username as agent_name 
                            FROM properties p 
                            JOIN users u ON p.created_by = u.id 
                            WHERE p.is_available = TRUE 
                            ORDER BY p.created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, inicial-scale=1.0">
    <title>HomePage</title>
    <link rel="stylesheet" href="assets/css/style1.css?v=<?php echo time(); ?>">
 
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
                <!-- Show when logged in -->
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
                <!-- Show when NOT logged in -->
                <li><a href="login.php">Login</a></li>
                <li><a href="signup.php">Sign Up</a></li>
            <?php endif; ?>
        </ul>
    </header>

    <div class="page-wrapper">
       
        <div class="post-slider">
            <h1 class="slider-title">Top Posts</h1>
            <i class="fas fa-chevron-left prev"></i>
            <i class="fas fa-chevron-right next"></i>


            <div class="post-wrapper">
                 <?php 
                // Fetch featured/recent properties for slider (limit to 5)
                $slider_properties = $conn->query("SELECT * FROM properties WHERE is_available = TRUE ORDER BY created_at DESC LIMIT 5");
                
                if ($slider_properties->num_rows > 0):
                    while ($slider_prop = $slider_properties->fetch_assoc()):
                ?>
                    <div class="post">
                        <?php if (!empty($slider_prop['image'])): ?>
                            <img src="assets/images/properties/<?php echo htmlspecialchars($slider_prop['image']); ?>" alt="<?php echo htmlspecialchars($slider_prop['title']); ?>" class="slider-image">
                        <?php else: ?>
                            <img src="assets/images/image1.jpg" alt="property" class="slider-image">
                        <?php endif; ?>
                        
                        <?php if ($is_logged_in && $user['role'] === 'User'): ?>
                            <button class="love-btn" data-property-id="<?php echo $slider_prop['id']; ?>">
                                <i class="fas fa-heart"></i>
                            </button>
                        <?php endif; ?>
                        
                        <h4><a href="property.php?id=<?php echo $slider_prop['id']; ?>"><?php echo htmlspecialchars($slider_prop['title']); ?></a></h4>
                       
                    </div>
                <?php 
                    endwhile;
                else:
                    // If no properties, show placeholder
                ?>
                    <div class="post">
                        <img src="assets/images/image1.jpg" alt="house1" class="slider-image">
                        <div class="post-info">
                            <h4><a href="#">No properties available yet</a></h4>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="content clearfix">
            
            <div class="main-content">
                <h1 class="recent-post-title">Recent Posts</h1>
               
                <?php if ($properties->num_rows > 0): ?>
                    <?php while ($property = $properties->fetch_assoc()): ?>
                        <div class="post clearfix">
                            <?php if (!empty($property['image'])): ?>
                                <img src="assets/images/properties/<?php echo htmlspecialchars($property['image']); ?>" alt="" class="post-image">
                            <?php else: ?>
                                <img src="assets/images/image1.jpg" alt="" class="post-image">
                            <?php endif; ?>
                            
                            <div class="post-preview">
                                <?php if ($is_logged_in && $user['role'] === 'User'): ?>
                                    <div>
                                        <h2><a href="property.php?id=<?php echo $property['id']; ?>"><?php echo htmlspecialchars($property['title']); ?></a></h2>
                                        <button class="btn love-btn" data-property-id="<?php echo $property['id']; ?>"><i class="fas fa-heart"></i></button>
                                    </div>
                                <?php else: ?>
                                    <h2><a href="property.php?id=<?php echo $property['id']; ?>"><?php echo htmlspecialchars($property['title']); ?></a></h2>
                                <?php endif; ?>
                                
                                <i class="far fa-user"></i><span><?php echo htmlspecialchars($property['agent_name']); ?></span>
                                &nbsp;
                                <i class="far fa-calendar"></i><span><?php echo date('M d, Y', strtotime($property['created_at'])); ?></span>
                                &nbsp;
                                <i class="fas fa-tag"></i><span>€<?php echo number_format($property['price'], 2); ?></span>
                                &nbsp;
                                <!--<i class="fas fa-map-marker-alt"></i><span><?php echo htmlspecialchars($property['location']); ?></span>
                                &nbsp;-->
                                <p class="preview-text">
                                    <?php echo substr(htmlspecialchars($property['description']), 0, 150) . '...'; ?>
                                </p>
                                <a href="property.php?id=<?php echo $property['id']; ?>" class="btn read-more">Read more</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="text-align: center; padding: 60px 20px; color: #999;">
                        <i class="fas fa-home" style="font-size: 60px; margin-bottom: 20px;"></i>
                        <h3>No properties available yet</h3>
                        <p>Check back soon for new listings!</p>
                    </div>
                <?php endif; ?>
            </div>
        
        
           
            <div class="sidebar">
                <div class="section search">
                    <h2 class="section-title">Search</h2>
                    <form action="index.html" method="post">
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
            </div>

        <!-- //CONTENT -->
        </div>

    <!-- //PAGE WRAPPER -->
    </div>

    <!-- FOOTER -->
    
    <?php include("footer.php");?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
   
    <?php if ($is_logged_in && $user['role'] === 'User'): ?>
        <script src="assets/js/love-button.js"></script>
    <?php endif; ?>

    <script src="assets/js/scripts.js"></script>
    
    
</body>
</html>