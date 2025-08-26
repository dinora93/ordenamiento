<?php
function bubbleSortDesc(&$arr) {
    $n = count($arr);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($arr[$j] < $arr[$j + 1]) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
            }
        }
    }
}

$numeros = [5, -2, 9, 1, -2, 7, 3, 9];

// Mostramos la lista antes de ordenar
echo "Lista original: " . implode(", ", $numeros) . "\n";

// Ordenamos con Bubble Sort descendente
bubbleSortDesc($numeros);

// Mostramos lista después de ordenar
echo "Lista ordenada (descendente): " . implode(", ", $numeros) . "\n";
?>
