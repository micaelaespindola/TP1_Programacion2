<?php
$productos = [
    "Miel" => 1500,
    "Fideos" => 2000,
    "Pan" => 1300,
    "Azucar" => 2500
];
$total = 0;
foreach ($productos as $producto => $precio){
    echo "El producto  $producto  cuesta: $precio"."\n";
    $total += $precio;
}
echo "la suma total es: ". $total;