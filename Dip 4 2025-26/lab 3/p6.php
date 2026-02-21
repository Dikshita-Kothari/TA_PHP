<?php
//global variable
$g = "Hello, World!";
function testGlobal() {
    //accessing global variable inside function
    global $g;
    //local variable
    $g = "Hello, PHP!";
    //static variable
    static $s = 0;
    $s++;
    echo "Static variable value: " . $s . "<br>";
    echo $g;
}
testGlobal();
echo "<br>";
//printing global variable
echo $g;


?>