<?php
function validacion($num){
    if($num > 0){
        return "el numero es positivo";
    }elseif($num < 0){
        return "el numero es negativo";
    }else{
        return "el numero es cero";
    }
}
$rta = validacion(-1);
echo $rta;
