<?php
// Lab 11 Practical 2: Calculate sum of first n numbers using recursion

function sumN($n) {
    if ($n == 0) return 0;
    return $n + sumN($n - 1);
}

echo "Sum of first 10 numbers: " . sumN(10) . "\n"; 