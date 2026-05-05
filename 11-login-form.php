<?php
    session_start();

    // Check if username and password is set in POST
    if(isset($_POST['username']) && isset($_POST['password'])){
        // Declare them as variable
        $username =$_POST['username'];
        $password =$_POST['password'];
        // Check username and password equals to battery and <code>
        if ($username == "battery" && $password =="<code>"){
        // Set user session as a robot
        $_SESSION['user'] = "a robot";

        // Use the following function to redirect to login success.
        header("Location: 11-login-success.php");
        }
    }

    // Auto-login if session exists
    // Check if user session is set
    if(isset($_SESSION['user'])){
        // Check if user session is a robot
        if($_SESSION['user'] == "a robot"){
            // Redirect user to login success!
            header("Location: 11-login-success.php");
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <title>Login Page</title>
</head>
<body>
    <form action="" method="post" class="">
        <div class="form-group">
            <label for ="username">Username: </label>
            <input type="text" class ="form-control" id = "username" name ="username" placeholder = "Username">
</div>
<div class = "form-group">
    <label for="password">Password:</label>
    <input type ="text" class="form-control" id="password" name="password" placeholder="Password">
            <br/>
            <input type="submit" class="btn btn-primary">
</div>
</body>
</html>