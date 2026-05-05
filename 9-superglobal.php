<?php
    echo"Server name:".$_SERVER["SERVER_NAME"];
    echo"<br/>";
    echo"Server IP:".$_SERVER["SERVER_ADDR"];
    echo"<br/>";
    echo"Request method:".$_SERVER["REQUEST_METHOD"];
    echo"<br/>";
    echo"Current script URL:" . $_SERVER["PHP_SELF"];

    /*
        The $_REQUEST superglobal variable is a combination of $_GET and $_POST at the same time.It can obtain information from both sides.
    */

        echo"<h1>REQUEST Superglobal Variable</h1>";
        echo"<br/>";
        $username =isset($_POST ['username'])?$_POST['username']:null;
    $password =isset($_POST ['password'])?$_POST['password']:null;

    $password = password_hash($password,PASSWORD_BCRYPT);
    

    echo $username;
    echo "<br/>";
    echo $password;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <title>Document</title>
</head>
<body>
    <form action="./9-superglobal.php" method="post" class="">
        <div class="form-group">
            <label for ="username">Username: </label>
            <input type="text" class ="form-control" id = "username" name ="username" placeholder = "Username">
</div>
<div class = "form-group">
    <label for="password">Password:</label>
    <input type ="password" class="form-control" id="password" name="password" placeholder="Password">
            <br/>
            <input type="submit" class="btn btn-primary">
</div>
</body>
</html>