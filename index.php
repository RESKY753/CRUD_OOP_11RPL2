<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="Assets/login.css">
</head>

<body>
    <div class="container">
        <h2>Login User</h2>
        <form id="login-form" action="Controllers/c_auth.php" method="post">
            <label for="username" class="form-label">Username:</label>
            <input type="text" id="username" name="username" class="form-control"><br><br>
            <label for="password" class="form-label">Password:</label>
            <input type="password" id="password" name="password" class="form-control"><br><br>
            <button type="submit" class="btn btn-primary" name="login">Login</button>
        </form>
    </div>
</body>

</html>