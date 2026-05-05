<?php

    function greetings(){
        return "Hello World";
    }
    function fullName($firstName,$lastName){
        return$firstName.' '.$lastName;
    }

    $firstName = "Paulchris";
    $lastName = "Yeow";

    echo greetings();
    echo"<br/>";
    echo fullName($firstName,$lastName);
    echo"<br/>";
    echo fullName("Micheal","Jackson");
    echo"<br/>";

    // Can you write a function that add 2 numbers together?


    function addition($num1,$num2){
        return $num1 +$num2;
    }
    echo addition(2,6);
?>