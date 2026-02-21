<?php
include 'db.php';

$sql = "SELECT id, name, email FROM users WHERE email = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);

$email = "john@example.com";
mysqli_stmt_execute($stmt);

// Get results
$result = mysqli_stmt_get_result($stmt);    //bind_result
while ($row = mysqli_fetch_assoc($result)) {    //stmt_fetch
    echo "ID: " . $row["id"] . " - Name: " . $row["name"] . " - Email: " . $row["email"] . "<br>";
}

// Close statement and connection
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
