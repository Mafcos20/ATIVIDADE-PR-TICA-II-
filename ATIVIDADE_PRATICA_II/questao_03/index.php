<?php

$produtos = [
["nome" => "celular", "quantidade" => 10, "preco" => 600],
["nome" => "caixa", "quantidade" => 5, "preco" => 20],
["nome" => "limpa bau", "quantidade" => 15, "preco" => 27],
["nome" => "blusa", "quantidade" => 12, "preco" => 23]
];

foreach ($produtos as $valor => $p){
$produtos[$valor]['total'] = $p['quantidade'] * $p['preco'];

}

print_r($produtos);

?>





