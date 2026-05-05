<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conditionals and Booleans</title>
</head>
<body>
    <?php 
        $age = 25;
        $isRaining =false;
        $isHungry =true;

        //Simple If Else
        if($age >= 18){
            echo "<h1>You are an adult!</h1>";
        }else{
            echo "<h1>You are not an adult.</h1>";
        }

        //Ternary Operator
        $bringUmbrella = $isRaining ? "Bring your umbrella":
        "Enjoy the sunshine!";
        echo "<h1>$bringUmbrella</h1>";

        //Ternary Operator Format
        //condition ? true case : false case
        $eat =$isHungry ? "Go Eat" : "You are Full~";
        echo "<h1> $eat</h1>";

        //If-Else-If
        $grade = 75;
        if($grade > 90){
            echo "<h1>Excellent Performance</h1>";
        }
        else if($grade > 80){
            echo "<h1>Great Performance</h1>";
        }
        else if($grade > 70){
            echo "<h1>Good Performance</h1>";
        }
        else if($grade > 60){
            echo "<h1>Satisfactory Performance</h1>";
        }
        else {
            echo "<h1>You failed!</h1>";
        }

    ?>
</body>
</html>