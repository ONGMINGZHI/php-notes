<?php
    session_start();

    if(isset($_GET['reset'])){
        if($_GET['reset']==='true'){
            unset($_SESSION['counter']);
        }
    }
    // Reset to 1 everytime in session variable

    if(!isset($_SESSION['counter'])){
        $_SESSION['counter'] = 1;
    }else{
        $_SESSION['counter']++;
    }
    // Add 1 everytime insession variable even after close website

    $newVariable=0;
    $newVariable++;
    // Reset to 1 everytime in normal variable
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Counter with Reset button</title>
</head>
<body>
    <h1>Welcome to a Session Counter</h1>
    <p>You have visited this session variable page <?=$_SESSION['counter']?> times.</p>
    <p>You have visited this normal variable page <?=$newVariable?> times.</p>
    <p><a href="?reset=true">Reset Counter</a></p>
</body>
</html>