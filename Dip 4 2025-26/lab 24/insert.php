<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="">
        Name: <input type="text" name="name"><br><br>
        Email: <input type="email" name="email"><br><br>
        Phone: <input type="text" name="phone"><br><br>
        <input type="submit" value="Submit">
    </form>
    <?php
        $conn = mysqli_connect("localhost", "  root", "", "student");
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }
        if (isset($_GET['name']) && isset($_GET['email']) && isset($_GET['phone'])) {
            $name = $_GET['name'];
            $email = $_GET['email'];
            $phone = $_GET['phone'];

            $sql = "INSERT INTO user (name, email, phone) VALUES ('$name', '$email', '$phone')";

            if (mysqli_query($conn, $sql)) {
                echo "New record created successfully";
                header("Location: read.php");
            } else {
                echo "Error: " . $sql . "<br>" . mysqli_error($conn);
            }
        }
    ?>
</body>
</html>