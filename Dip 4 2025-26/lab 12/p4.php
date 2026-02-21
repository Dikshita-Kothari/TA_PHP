<?php
// Lab 11 Practical 4: Generate Fibonacci series of N numbers using recursion

function fibonacci($n) {
    if ($n == 0) return 0;
    if ($n == 1) return 1;
    return fibonacci($n - 1) + fibonacci($n - 2);
}

$N = 10;
echo "Fibonacci series: ";
for ($i = 0; $i < $N; $i++) {
    echo fibonacci($i) . " ";
}
echo "\n"; 