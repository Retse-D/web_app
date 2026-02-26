<?php
session_start();
include "../../connect.php";

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

// Fetch current user data
$result = $conn->query("SELECT * FROM users WHERE email='$email'");
$user = $result->fetch_assoc();

// Check if user is admin
if ($user['role'] !== 'Admin') {
    header("Location: ../../index.php");
    exit();
}

// Handle delete request
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Get property info to delete image
    $prop_result = $conn->query("SELECT image FROM properties WHERE id='$id'");
    if ($prop_result->num_rows > 0) {
        $prop = $prop_result->fetch_assoc();
        
        // Delete image file if exists
        if (!empty($prop['image'])) {
            $image_path = "../../assets/images/properties/" . $prop['image'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
    }
    
    // Delete from database
    $conn->query("DELETE FROM properties WHERE id='$id'");
    $_SESSION['manage_success'] = 'Property deleted successfully!';
    
    header("Location: index.php");
    exit();
}

// Get success/error messages
$manage_success = $_SESSION['manage_success'] ?? '';
$create_success = $_SESSION['create_success'] ?? '';
unset($_SESSION['manage_success']);
unset($_SESSION['create_success']);

// Fetch all properties (not just available ones)
$properties = $conn->query("SELECT p.*, u.username as agent_name 
                            FROM properties p 
                            JOIN users u ON p.created_by = u.id 
                            ORDER BY p.created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, inicial-scale=1.0">
    <title>Admin - Manage Posts</title>
    <link rel="stylesheet" href="../../assets/css/style1.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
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

    <!-- ADMIN WRAPPER -->
    <div class="admin-wrapper">
       
        <!--LEFT SIDEBAR-->
           <div class="left-sidebar">
                <ul>
                    <li><a href="../../index.php">Homepage</a></li>
                    <li><a href="index.php">Manage Posts</a></li>
                    <li><a href="../users/index.php">Manage Users</a></li>
                    
                </ul>
           </div>
         <!--//LEFT SIDEBAR-->
           
           
        <!--ADMIN CONTENT-->
           <div class="admin-content">
                <div class="button-group">
                    <a href="create.php" class="btn btn-big">Add Post</a>
                    <a href="index.php" class="btn btn-big">Manage Posts</a>
                </div>
                <div class="content">
                    <h2 class="page-title">Manage Posts</h2>
                    <?php if ($manage_success): ?>
                        <div class="msg success">
                            <?php echo htmlspecialchars($manage_success); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($create_success): ?>
                        <div class="msg success">
                            <?php echo htmlspecialchars($create_success); ?>
                        </div>
                    <?php endif; ?>

                    <table>
                        <thead>
                            <th>No</th>
                            <th>Property Title</th>
                            <th>Agent</th>
                            <th>Price</th>
                            <th>Date Created</th>
                            <th colspan="2">Action</th>
                        </thead>
                        <tbody>
                            <?php 
                            $counter = 1;
                            while ($row = $properties->fetch_assoc()): 
                            ?>
                            <tr>
                                <td><?php echo $counter++; ?></td>
                                <td><?php echo htmlspecialchars($row['title']); ?></td>
                                <td><?php echo htmlspecialchars($row['agent_name']); ?></td>
                                <td><?php echo number_format($row['price'], 2); ?></td>
                                <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                <!--<td><a href="#?id=<?php echo $row['id']; ?>" class="publish">Publish</a></td>-->
                                <td><a href="edit.php?id=<?php echo $row['id']; ?>" class="edit">Edit</a></td>
                                <td><a href="index.php?delete=<?php echo $row['id']; ?>" class="delete" onclick="return confirm('Are you sure you want to delete this property?')">Delete</a></td>
                            </tr>
                             <?php endwhile; ?>
                            
                            <?php if ($properties->num_rows == 0): ?>
                            <tr>
                                <td colspan="7" style="text-align: center;">No posts found</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                </div>
           </div>

        <!--//ADMIN CONTENT-->

    <!-- //ADMIN WRAPPER -->
    </div>

    

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <script src="../../assets/js/scripts.js"></script>
    
    
</body>
</html>