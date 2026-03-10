<?php
    session_start();

    if(!isset($_SESSION['id'])){
        header('Location: project_login.php');
        exit;
    }

    $servername="localhost";
    $db_username="root";
    $db_password="";
    $dbname="blogsite";

    $conn = new mysqli($servername,$db_username,$db_password, $dbname);
    if($conn->connect_error){
        die("Connection failed");
    }

    //get data
    $stmt = $conn->prepare("SELECT username, email FROM user_reg WHERE id = ?");
    $stmt->bind_param("i",$_SESSION['id']);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0) { //see if user has id (exists)
        $user = $result->fetch_assoc();
    } else {
        echo "User not Found";
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="profile.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
</head>
<body>
    <div class="userdata">
        <div id="userdata">
            <div style="display: flex; justify-content: center;">
            <img src="images/logo1.png" alt="delish logo" 
            style="width:100px; height:100px;
            border-radius: 20px; object-fit: cover;">
            </div>

            
        <label for="username">Username:</label>
        <div style="background-color: whitesmoke; padding: 0px 10px 0px 10px;">
        <p>
            <?php echo htmlspecialchars($user['username']); ?>
        </p>
        </div>
        
    
    
    <label for="email">Email:</label>
    <div style="background-color: whitesmoke; padding: 0px 10px 0px 10px;">
    <p>
      <?php echo htmlspecialchars($user['email']);?>
    </p>
    </div>
   
   
    
    <div class="links">
        <a href="homepage.php">Go Back</a>
        <a href="logout.php">Logout</a>
    </div>
        </div>

    </div>
    
    
    
</body>
</html>