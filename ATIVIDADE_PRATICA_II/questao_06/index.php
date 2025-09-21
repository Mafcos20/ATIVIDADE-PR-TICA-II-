<?php

function dimencaoCirculo($raio){
return $raio * 3.14;
}

function dimencaoQuadrado ($lado){
return $lado  * $lado;
}

function dimencaoRetangulo($base, $altura){
return $base * $altura;
}

echo "O que você quer descobrir hoje? \nQuadrado = 1\nRetângulo = 2\nCírculo = 3";
$formas = (int) trim(fgets(STDIN));

switch($formas){
case 1:
    echo "Digite o lado do Quadrado: ";
    $lado = (float) trim(fgets(STDIN));
    echo"\nA area do Quadrado é: " . dimencaoQuadrado($lado) . "\n";
    break;

case 2:
    echo "Digite o raio do Circulo: ";
    $raio = (float) trim(fgets(STDIN));
    echo"\nA area do Circulo é: " . dimencaoCirculo($raio) . "\n";
    break;

case 3:
    echo "Digite a base do retangulo: ";
    $base = (float) trim(fgets(STDIN));
    echo "Digite a altura do retangulo: ";
    $altura = (float) trim(fgets(STDIN));
    
    echo "\nA area do Retangulo é: " . dimencaoRetangulo($base, $altura). "\n";
    break;

default: 
echo "Você não digitou nenhum dos três. Repita\n";


}


?>