<?php
$id = $_GET['id'];
$conn = mysqli_connect("localhost", "root", "", "student");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$sql = "DELETE FROM user WHERE id=$id";
if (mysqli_query($conn, $sql)) {
    header("Location: read.php");
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
mysqli_close($conn);

?>