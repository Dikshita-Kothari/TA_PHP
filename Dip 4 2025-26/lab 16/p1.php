<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post" action="student_validate.php">
  Name: <input type="text" name="name"><br>
  Age: <input type="text" name="age"><br>
  Email: <input type="text" name="email"><br>
  <input type="submit">
</form>

<?php
if(isset($_POST['name'])) {
  echo "Lab 14 - A1\n";
  $name = $_POST['name'];
  $age = $_POST['age'];
  $email = $_POST['email'];

  if (empty($name) || empty($age) || empty($email)) {
      echo "All fields are required\n";
  } elseif (!preg_match("/^[0-9]+$/", $age)) {
      echo "Age must be a number\n";
  } elseif (!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-z]{2,}$/", $email)) {
      echo "Invalid email\n";
  } else {
      echo "Valid Data\n";
  }
}
?>


</body>
</html>