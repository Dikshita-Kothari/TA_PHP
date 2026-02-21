<?php

// Input array
$arr = array(4, 1, 9, 3, 7);
$n = count($arr);

// Sorting in descending order
for ($i = 0; $i < $n - 1; $i++) {
    for ($j = $i + 1; $j < $n; $j++) {
        if ($arr[$i] < $arr[$j]) {  // Swap for descending
            $temp = $arr[$i];
            $arr[$i] = $arr[$j];
            $arr[$j] = $temp;
        }
    }
}

// Printing sorted array
echo "Array in Descending Order: ";
for ($i = 0; $i < $n; $i++) {
    echo $arr[$i] . " ";
}

?>
