<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration form</title>
</head>
<body>
    <form action="controller.php" method="post">
  Name: <input type="text" name="name">
  Num: <input type="text" name="num">
  rno: <input type="text" name="rno">
  <input type="submit">
</form>
<?php
if(isset($_GET['name']) || isset($_POST['name']) || isset($_REQUEST['name'])){
  echo "Lab 13 - A1\n";
  echo "GET: " . $_GET['name'] . "\n";
  echo "POST: " . $_POST['name'] . "\n";
  echo "REQUEST: " . $_REQUEST['name'] . "\n";
}
?>


</body>
</html>