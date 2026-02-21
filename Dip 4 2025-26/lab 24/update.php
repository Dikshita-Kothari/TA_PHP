<?php
$id = $_GET['id'];
$conn = mysqli_connect("localhost", "root", "", "student");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$sql = "SELECT * FROM user WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="">
        Name: <input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>
        Email: <input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>
        Phone: <input type="text" name="phone" value="<?php echo $row['phone']; ?>"><br><br>
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <input type="submit" value="Update">
        <?php
        if (isset($_GET['name']) && isset($_GET['email']) && isset($_GET['phone']) && isset($_GET['id'])) {
            $name = $_GET['name'];
            $email = $_GET['email'];
            $phone = $_GET['phone'];
            $id = $_GET['id'];

            $sql = "UPDATE user SET name='$name', email='$email', phone='$phone' WHERE id=$id";

            if (mysqli_query($conn, $sql)) {
                echo "Record updated successfully";
                header("Location: read.php");
            } else {
                echo "Error updating record: " . mysqli_error($conn);
            }
        }
        ?>
    </form>
</body>
</html>