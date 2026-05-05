<style>
    *{
        font-size:36px;
    }
</style>
<?php 
    //For Loop
    for ($i = 0; $i<10; $i++){
        echo "$i ";
    }

    //While Loop
    $j = 0;
    while($j < 20){
        //I add a conditinal here .
        if($j % 2 ==0){
            echo "$j ";
        }
        $j++;
    }

    //Arrays
    $fruits = array("apple","banana","cherry");
    //^ and the one below mean the same thing
    $fruits = ["apple","banana","cherry"];

    //How to access 'banana'?
    // echo$fruits[1];
    // Method 1:The Lame Way
    // for ($index = 0; $index < count($fruits); $index++){
    //     echo $fruits[$index];
    // }

    // Method 2: The cool kids way
    foreach($fruits as $fruit){
        echo "$fruit";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arrays and Loops</title>
</head>
<body>
    <h1>Fruits!</h1>
    <ul>
        <!-- Use PHP to render the fruits in a list here -->
         <!-- Hint:  Just include li in the echo. -->
          <?php 
          foreach($fruits as $fruit){
        echo "<li>$fruit</li>";
    }
    ?>
    </ul>
</body>
</html>