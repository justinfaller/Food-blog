<?php
    // Get form data
$name = trim($_POST['username']);
$password = trim($_POST['password']);
$confirm_password = trim($_POST['confirm_password']);
$email = trim($_POST['email']);


if ($password !== $confirm_password) {
    die("Passwords do not match");
}

// Connect to the datacase
$servername="localhost";
$db_username="root";
$db_password="";
$dbname="blogsite";

$conn = new mysqli($servername,$db_username,$db_password, $dbname);

//hash password before sending to db
$password_hash = password_hash($password, PASSWORD_DEFAULT);


// Prepare and execute an INSERT statement
$stmt = $conn->prepare("INSERT INTO user_reg 
(username, password, email ) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name,$password_hash, $email );

if ($stmt->execute()) {
    echo "New record created successfully";
    $url = "project_login.php";
    header('Location: '.$url);
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>