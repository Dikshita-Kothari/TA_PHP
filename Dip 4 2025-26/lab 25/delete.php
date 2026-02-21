<?php
include 'db.php';

$sql = "DELETE FROM users WHERE email = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);

$email = "john@example.com";

if (mysqli_stmt_execute($stmt)) {
    echo "Record deleted successfully";
} else {
    echo "Error: " . mysqli_stmt_error($stmt);
}

// Close statement and connection
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
