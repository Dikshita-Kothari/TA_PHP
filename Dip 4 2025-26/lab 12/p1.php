<?php
// Lab 11 Practical 1: Print numbers from N to 1 using recursion

function printReverse($n) {
    if ($n < 1) return;
    echo $n . " ";
    printReverse($n - 1);
}

printReverse(10); 