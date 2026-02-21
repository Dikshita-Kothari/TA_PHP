<?php
// Lab 11 Practical 5: Check whether the number is prime or not using recursion

function isPrime($n, $i = 2) {
    if ($n <= 2) return ($n == 2);
    if ($n % $i == 0) return false;
    if ($i * $i > $n) return true;
    return isPrime($n, $i + 1);
}

$num = 17;
if (isPrime($num)) {
    echo "$num is a prime number.\n";
} else {
    echo "$num is not a prime number.\n";
} 