<?php
function valor_final($precio){
    $descuento = $precio-($precio*0.10);
    return $descuento;
}
$rta = valor_final(100);
echo "valor final aplicando un descuento del 10% " . $rta;