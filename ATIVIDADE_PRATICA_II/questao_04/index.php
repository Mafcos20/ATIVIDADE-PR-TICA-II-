<?php

$matrizA = [
    [5, 6, 9],
    [3, 2, 8],
    [2, 0, 1]
];

$matrizB = [
    [2, 5, 7],
    [8, 0, 9],
    [6, 3, 1]
];

$resultado = [];
for ($i = 0; $i <= 2; $i++) {
    for ($j = 0; $j <= 2; $j++) {
        $resultado[$i][$j] = $matrizA[$i][$j] + $matrizB[$i][$j];
    }
}

echo "Matriz resultante (soma): \n";
for ($i = 0; $i <= 2; $i++) {
    for ($j = 0; $j <= 2; $j++) {
        echo $resultado[$i][$j] . " ";
    }
    echo "\n";
}
