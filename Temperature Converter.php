<?php 
// C/5 = F - 32/9;


const FACTOR = 9/5;
const OFFSET = 32;
    
echo"inter your temparature";

$temparature = (float)readline();
echo "Convert to (F: Farenheite C: Calcius)";

$choice = readline();

switch ($choice) {
    case "F":
        $result = $temparature * FACTOR + OFFSET;
        echo"Temparature Is In Farenheit $result";
        break;

    case "C":
        $result = ($temparature - OFFSET) / OFFSET;
          echo"Temparature Is In Calcius $result";
        break;

    default:
    echo "Invalid Choice";
    break;
}

// Output = inter your temparatureConvert to (F: Farenheite C: Calcius)Invalid Choice !

echo "<br>";

$temperature = 60;
$unit = "C";

if ($unit == "C") {
    $fahrenheit = ($temperature * 9/5) + 32;
    echo "The temperature $temperature °C = $fahrenheit °F";
} elseif ($unit == "F") {
    $celsius = ($temperature - 32) * 5/9;
    echo "The temperature $temperature °F = $celsius °C";
} else {
    echo "Please provide a valid unit (C or F)";
}

// Output = The temperature 60 °C = 140 °F !
?>