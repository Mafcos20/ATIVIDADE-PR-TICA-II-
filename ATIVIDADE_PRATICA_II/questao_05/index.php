<?php

function inverteC($celsius){
return $celsius * 1.8 + 32;
}

function inverteF($fahren){
return ($fahren - 32) / 1.8;
}

echo "Digite a temperatura em Celsius: ";
$celsius = (float) trim(fgetc(STDIN));


echo "Digite a temperatura em Fahrenheit: ";
$fahren = (float) trim(fgetc(STDIN));

echo "\nTemperatura em celsius: {$celsius} ºC\n";
echo "invereter em  Fahrenheit: " . inverteC($celsius) . "ºF\n";


echo "\nTemperatura em fahren: {$fahren} ºF\n";
echo "inverter em Celsius: " . inverteF($fahren) . "ºC\n";
?> 