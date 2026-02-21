<?php
$c = 0;
if(!isset($_COOKIE['c'])){
    $c++;
    setcookie("count", $c);
    echo $_COOKIE['count'];
}else{
    echo $_COOKIE['count'];
}
?>
