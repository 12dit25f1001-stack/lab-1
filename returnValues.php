<?php

echo "<h2>Return Value</h2>";
function calculateTotal($price, $quantity) {
$total = $price * $quantity;
return $total; // Sends the result back
}
$bill = calculateTotal(10, 5);
echo "Total Bill: RM " . $bill;

?>