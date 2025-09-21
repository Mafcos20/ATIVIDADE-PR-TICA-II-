  <?php
  $frutas = [];

  for ($i = 1; $i <= 5; $i++) {
    echo "escreva cinco frutas $i:";
    $fruta = trim(fgets(STDIN));
    $frutas[] = $fruta;
  }

  sort($frutas);

  echo "\nFrutas  em orden alfabetica:\n";
  foreach ($frutas as $fruta) {
    echo "- $fruta\n";
  }
  ?>