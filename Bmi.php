<?php

echo"<h2>Bmi Calculation checker </h2>";
echo"<hr>";

function checkBmi($weight , $height){
    $bmi = $weight / ($height * $height);
    return $bmi;
}

$weight = 72.56;
$height = 1.81;

$result = checkBmi($weight, $height);

echo "BMI = " . number_format($result, 2);

echo "<hr>";
echo "<h3>Built In funtion</h3>";

echo "Strlen <br>";
$password = "password123";

$checkPassword = strlen($password);
$cleanPassword = strlen($password);

$checkPassword = strlen($password);
echo $checkPassword;

if($checkPassword >= 8) {
    echo "<br>Pendaftaran dibenarkan";
} else {
     echo "<br>password kurang dari 8 karakter";
}

echo "<br>";
echo strtolower($password);
?>