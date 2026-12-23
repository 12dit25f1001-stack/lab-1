<?php

// Define the function
function greetStudent($name)
{
echo "Hello $name, welcome to Full Stack class!<br>";
}

function greetStudentClass($name , $Class){
    echo "Hello $name , from class $Class <br>";

}

$studName = ["fareez", "abu", "kimm", "leon"];

foreach ($studName as $namaPelajar){
    greetStudent($namaPelajar);
    echo "<hr>";
}

greetStudentClass("fareez" , "DIT4B");

?>