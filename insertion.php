<?php
function insertionSort(&$arreglo) {
    $n = count($arreglo);

    for ($i = 1; $i < $n; $i++) {
        $key = $arreglo[$i];
        $j = $i - 1;

       
        while ($j >= 0 && strcasecmp($arreglo[$j], $key) > 0) {
            $arreglo[$j + 1] = $arreglo[$j];
            $j--;
        }
        $arreglo[$j + 1] = $key;
    }
}


$nombres = ["Juan", "María", "Sofía", "Roberto", "Eli"];

echo "Lista original: " . implode(", ", $nombres) . "\n";

insertionSort($nombres);

echo "Lista ordenada alfabéticamente: " . implode(", ", $nombres) . "\n";
?>
