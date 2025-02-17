<?php
$n1 = 10;
$n2 = 20;
$n3 = 30;

if ($n1 > $n2) {
    if ($n1 > $n3) {
        echo " $n1 é o maior numero";
    } else {
        echo "$n3 é o maior numero";
    }
} elseif ($n2 > $n3) {
    echo "$n2 é o maior numero";
} elseif ($n3 > $n1) {
    echo "$n3 é o maior numero";
} else{
    echo " todos os 3 numeros tem o mesmo valor";
}


?>