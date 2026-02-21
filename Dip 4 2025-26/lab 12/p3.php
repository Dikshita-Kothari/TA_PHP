<?php
// Lab 11 Practical 3: Calculate factorial of a number using recursion

function factorial($n) {
    if ($n == 0) return 1;
    return $n * factorial($n - 1);
}

echo "Factorial of 5 is: " . factorial(5) . "\n"; 