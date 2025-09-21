<?php
// Questão 02 - Ler 10 números e separar pares e ímpares (sem implode)

$numeros = [];
$pares = [];
$impares = [];

// Ler os 10 números
for ($i = 1; $i <= 10; $i++) {
    echo "Digite 10 numeros $i: ";
    $num = (int)(trim(fgets(STDIN)));
    $numeros[] = $num;
}

// Separar pares e ímpares usando foreach
foreach ($numeros as $num) {
    if ($num % 2 == 0) {
        $pares[] = $num;
    } else {
        $impares[] = $num;
    }
}

echo "\nNúmeros pares:\n";
foreach ($pares as $p) {
    echo "- $p\n";
}

echo "\nNúmeros ímpares:\n";
foreach ($impares as $i) {
    echo "- $i\n";
}