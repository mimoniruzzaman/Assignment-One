<?php 
// 0 to 100 unit = 5 Taka!
// 101 to 200 unit = 10 Taka!
// 201 to 300 unit = 15 Taka!

$units = 201;

if($units <= 100){
    $bill = 100 * 5;

}elseif($units <= 200){
    $bill = 100 * 5 + ($units - 100) * 10;
    
}else{
    $bill = 100 * 5 + 100 * 10 + ($units - 200 ) * 15 ;
}

echo $bill;

// Output: 1515 !


echo "<br>";

$units = 150;  
$bill = 0;

if ($units <= 50) {
    $bill = $units * 3.50;
} elseif ($units <= 100) {
    $bill = (50 * 3.50) + (($units - 50) * 4.00);
} elseif ($units <= 200) {
    $bill = (50 * 3.50) + (50 * 4.00) + (($units - 100) * 5.20);
} else {
    $bill = (50 * 3.50) + (50 * 4.00) + (100 * 5.20) + (($units - 200) * 6.50);
}

// Show output
echo "Total Electricity Bill for $units units = " . number_format($bill, 2) . " Taka";



?> 