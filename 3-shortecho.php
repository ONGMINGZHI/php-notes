<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Short Echo Syntax</title>
</head>
<body>
    <?php 
        $name = "Ming Zhi";
        $age =13;

        $studentName = "Ming Zhi";
        $studentAge = 18;
        //use <?= to do a short echo, followed by '?'>
        //It's basically an echo, but you can write it easier
        //Because you will be writting normal HTML/CSS/JS
    ?>
    <h1>My name is <?= $name ?> and I am <?= $age ?> years old</h1>
    <h2>and with my age, I can <?= $age >18 ? "enter the bar" :
    "not enter the bar" ?> and I am <?= $age > 18 ? "happy" : "sad" ?></h2>
</body>
</html>