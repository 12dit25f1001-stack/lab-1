<?php
/* DFP40443: Full Stack Web Development
Activity: My First PHP Script
Name: Faiq
*/
// This line prints a message to the browser
echo "<h1 style='text-align: center;'>Hello World!<h1>";

   $nama = "ahmad";
     $umur = 19;
     $berat = 65.75;
     $idStudent = true;

# You can also include HTML tags inside echo
echo "<h1 style='text-align: center;'>=================Welcome to PHP Programming=================</h1>";
echo "<br>";
echo "<h1 style='text-align: center;'>Selamat Datang $nama <h1>";

echo "<hr>";

     //display output
     echo "Name: $nama" ."<br>"; 
     echo "Age: $umur" ."<br>";
     echo "Weight: $berat" ."<br>";
     echo "Is: $idStudent" ."<br>";

echo"<hr>";

echo "<h1>============Vafriable Vs Constant============</h1>";

echo"<br>";

define("TAX_RATE", 0.06);

$itemName = "Laptop";
$price = 2500;

$totalTax = $price * TAX_RATE;
$totalprice = $price + $totalTax;

echo "Item:" .$itemName . "<br>";
echo "Base Price: RM" .$price . "<br>";
echo "total with Tax: RM" .$totalprice . "<br>";


echo"<hr>";

echo "<h1>========Site Url========<h1>";

define("SITE_URL","https://pkt.mypolycc.edu.my");

echo 'Thank You For Visiting - ' . SITE_URL;

?>