<?php
    session_start();

    if(!isset($_SESSION['user'])){
        header("Location:11-login-form.php");
    }

    // !isset is used when the input doesn't exist or is empty
    // isset is for the input exist
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Success!</title>
</head>
<body>
    <h1>Congratulations! You are logged in as <?= $_SESSION['user'] ?>.</h1>
    <h2><a href="./11-logout.php?logout=true">Click here to logout</a></h2>
</body>
</html>