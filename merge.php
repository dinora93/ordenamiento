<?php
function mergeSort($arr) {
    if (count($arr) <= 1) {
        return $arr;
    }

    $middle = intval(count($arr) / 2);
    $left = array_slice($arr, 0, $middle);
    $right = array_slice($arr, $middle);

    
    $left = mergeSort($left);
    $right = mergeSort($right);

   
    return merge($left, $right);
}

function merge($left, $right) {
    $result = [];

    while (count($left) > 0 && count($right) > 0) {
        
        $result[] = (strcasecmp($left[0], $right[0]) <= 0) ? array_shift($left) : array_shift($right);
    }

 
    return array_merge($result, $left, $right);
}


$palabras = ["Manzana", "Piña", "Banana", "Sandia", "Melón", "Fresa"];


echo "Lista original: " . implode(", ", $palabras) . "\n";


$ordenadas = mergeSort($palabras);


echo "Lista ordenada alfabéticamente: " . implode(", ", $ordenadas) . "\n";
?>
