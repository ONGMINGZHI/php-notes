<?php
// This is associative array
$user1 = [ //Notice what bracket it's using
    'name'=>'John', //Use arrow symbol to represent key-value-pair
    'age'=>13,
    'is_student'=>true
];

$user2 = [
    'name'=>'Paul',
    'age'=>15,
    'is_student'=>false
];

var_dump($user1); 
// shows the array values:strings,indices,booleans
echo"<br>";
print_r($user1);
// does not show any array values
echo"<br>";
echo $user1['name'];
// cannot echo arrays,only can echo values:strings,booleans,indices!
echo"<br>";
echo $user1['age'];
echo"<br>";
echo $user1['is_student'];
echo"<br>";
// What does not work
// Do not echo array directly

// Echo $user1;

// The above code does not work

// An array associative arrays,
$users = [$user1,$user2];
echo"<br>";


echo "Users array:" ; print_r($users);
echo"<br>";
echo"<br>";
echo "Inside first item of users array" ; print_r( $users[0]);
echo"<br>";
echo "Inside second item of users array" ; print_r( $users[1]);
echo"<br>";
echo "Name of the second person in the users array:";
echo $users[1]['name'];

// Small exercise:

// User the array $users,output a table that contains their name,age and whether thry are a student or not.
// Hint:Use for-loop,or foreach loop . Up to you

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Associative Array</title>
</head>
<body>
  <table>
    <tr>
        <th>Name</th>
        <th>Age</th>
        <th>Student</th>
    </tr>
  
  <?php
  foreach($users as $user) {
    echo "<tr>";
    echo "<td>" .$user['name'] ."</td>";
    echo "<td>" .$user['age'] ."</td>";
    echo "<td>" .$user['is_student']. "</td>";
    echo "</tr>";
  }
  ?>
  </table>
  <!-- Alternative nmethod,with short hand -->
   <table>
    <tr>
        <th>Name</th>
        <th>Age</th>
        <th>Student</th>
    </tr>
  
  <?php
    foreach($users as $user) : ?>
        <tr>
        <td><?= $user['name']; ?></td>
        <td><?= $user['age']; ?></td>
        <td><?= $user['is_student']; ?></td>
        </tr>
    <?php endforEach; ?>

    </table>
</body>
</html>




