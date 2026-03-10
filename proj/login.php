<?php
    ini_set('display_errors', 1);
    error_reporting(E_ALL);

    session_start();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $password = $_POST['password'];
    
        // Validate input
        if (empty($username) || empty($password)) {
            echo "Please fill in all fields.";
            exit;
        }
//Connect to db
$servername="localhost";
$db_username="root";
$db_password="";
$dbname="blogsite";

$conn = new mysqli($servername,$db_username,$db_password, $dbname);
if($conn->connect_error){
    die("Connection Failed");
}

//get data from db
$stmt = $conn->prepare("SELECT id, username,password FROM user_reg WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

//check if data exists
if($result->num_rows == 1){
    $row = $result->fetch_assoc();

    //set variable for current user session
    if(password_verify($password, $row['password'])) {
        echo "Password correct";
        $_SESSION['id'] = $row['id'];
        $_SESSION['username'] = $row['username'];

        
        header('Location: profile.php');
        exit;
    } else {
        echo "<script>
                alert('Incorrect Username or Password');
                </script>";
                header('Location: project_login.php');

    }
} else {
    echo "<script>
        alert('Incorrect Username or Password');
        </script>";
        header('Location: project_login.php');

}
    $conn->close();
}
?>