<?php
$item = $_GET['item'];
?>

<!DOCTYPE html>
<html lang = "en">
    <head>
        <meta charset = "UTF-8">
        <meta name = "viewport" content = "width=device-width, initial-scale=1.0">
        <title>pos sustem</title>
    </head>
    <body>

    <h2>POS System</h2>
    <hr>

    <?php
    $item = "coffee";

    switch ($item){
        case "coffee":
            $price = 1.00;
            break;
        case "Tea":
            $price = 0.80;
            break;
        case "cappucino":
            $price = 5.00;
            break;
        case "orange":
            $price = 2.50;
            break;
        default:
             $price = 0.00;
             echo "Item Does not exist";
    }
$total = $price * 15;
    echo "Item Name : $item <br>";
    echo "price per item :RM " . number_format($price, 2);
    echo "<br> Total :RM" . number_format($total, 2)

     ?>
</hr>
     </body>
</html>
    
    
    
    
    
    
    
    
    
    
    
    
    ?>