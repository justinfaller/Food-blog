<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="project_login.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
</head>
<body>
    <form action="register.php" method="post">
    <div class="login_field">
        <div id="login_field">
            <label for="username">Username:</label>
            <input name="username" type="text" id="username" required>

        <label for="password">Password:</label>
        <input name="password" type="password" id="password" required>

        <label for="confirm_password">Confirm Password:</label>
        <input name="confirm_password" type="password" id="confirm_password" required>

        <label for="email">Email:</label>
        <input name="email" type="email" id="email" required>

        <input type="submit" name="submit" id="submit" value="Submit">
        </div>
        <div>
            <a href="project_login.php">Go Back</a>
        </div>
    </div>
    </form>
</body>
</html>