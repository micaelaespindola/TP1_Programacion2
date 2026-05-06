<?php
$nombre = "Pedro";
$edad = 8;
if($edad >= 18){
    echo "Bienvenido al evento ".$nombre;
}elseif ($edad <= 0 ){
    echo "Error, valor inválido";
}else{
    echo "Usted es menor de edad, acceso denegado";
}