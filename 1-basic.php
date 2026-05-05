<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My First PHP File</title>
</head>
<body>
  <?php
      echo"<h1>Hello World.</h1>";
      //'echo' just means print to document

      //Variable basics
      $age = 18;// Integer/ Number

      $name = "Ming Zhi"; // String
      echo"<h1>I am $name, I am $age years old. </h1>";

      $isStudent = true;
      //Booleans are trickier,
      //they do not echo well, you have to convert them into
      //string using the method below
      $isStudentString = $isStudent ? "true": "false";
      echo"<h2>It is $isStudentString that I am a student.</h2>";
  ?>
  <h1>This is another heading from normal HTML.</h1>
  <script>
    console.log("This is from JS , and<?php echo " This is from PHP"; ?>")
  </script>
</body>
</html>