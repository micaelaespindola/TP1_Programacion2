<?php
$presupuesto = 5000;
$precio_producto = 5000;
$precio_envio = 2500;
$total = $precio_producto + $precio_envio;
$monto = $presupuesto - $total;
if($total > $presupuesto){
    echo "No es posible realizar la compra, te falta $monto para completar";
}elseif($total < $presupuesto && $monto > 0){
    echo "Compra realizada" . "\n" . "Tu cambio es $monto";
}else{
    echo "Compra realizada";
}