

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="project_login.css">
    <script src="jquery.js"></script>
    <script type="text/javascript" src="project.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>
    <form action="login.php" method="POST">
    <div class="login_field">
        <div id="login_field">
        <label for="username">Username:</label>
        <input name="username" type="text" id="username" required>
        <label for="password">Password:</label>
        <input name="password" type="password" id="password" required>
        <input type="submit" name="submit" id="submit" value="Login">
        </div>
            <div id="signup_label"><label for="" >No Account?</label>
                 <a href="project_registration.php">Sign Up</a>
            </div>
            <div>
                <a href="homepage.php">Go Back</a>
            </div>
        
    </div>
    </form>
    
    
</body>
</html>