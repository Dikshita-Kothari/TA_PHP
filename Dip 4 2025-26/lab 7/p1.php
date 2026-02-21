<?php
echo "LAB-7 A1(a)<br>";
for ($i = 1; $i <= 5; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo "* ";
    }
    echo "<br>";
}
?>


<?php
echo "LAB-7 A1(b)<br>";
for ($i = 1; $i <= 5; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo $j . " ";
    }
    echo "<br>";
}
?>

<?php
echo "LAB-7 B2(b)<br>";
for ($i = 5; $i >= 1; $i--) {
    for ($j = 1; $j <= $i; $j++) {
        echo "* ";
    }
    echo "<br>";
}
?>

<?php
echo "LAB-7 C3(c)<br>";
for ($i = 1; $i <= 5; $i++) {
    for ($k = $i; $k <= 5; $k++) {
        echo $k . " ";
    }
    echo "<br>";
}
?>

<?php
echo "LAB-7 A1(c)<br>";
for ($i = 1; $i <= 5; $i++) {
    for ($j = 5; $j >= 6 - $i; $j--) {
        echo $j . " ";
    }
    echo "<br>";
}
?>


<?php
echo "LAB-7 C3(a)<br>";
$num = 1;
for ($i = 1; $i <= 5; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo $num . " ";
        $num++;
    }
    echo "<br>";
}
?>