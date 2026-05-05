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
    <form action="./7-GET.php" method="get" class="">
        <div class="form-group">
            <label for ="name">Name: </label>
            <input type="text" class ="form-control" id = "name" name ="name" placeholder = "Name">
</div>
<div class = "form-group">
    <label for="Age">Age:</label>
    <input type ="text" class="form-control" id="age" name="age" placeholder="Age">
            <br/>
            <input type="submit" class="btn btn-primary">
</div>
</body>
</html>
<?php


    $name =isset($_GET ['name'])?$_GET['name']:null;
    $age =isset($_GET ['age'])?$_GET['age']:null;

    echo $name;
    echo "<br/>";
    echo $age;
?>
