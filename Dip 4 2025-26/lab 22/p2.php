<?php
    $con = mysqli_connect("localhost", "root", "", "employee");;
    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    //insert data
    $insert = "INSERT INTO users (name, email) VALUES ('John Doe','abc@gmail.com')";
    if (mysqli_query($con, $insert)) {
        echo "New record created successfully<br>";
    } else {
        echo "Error: " . $insert . "<br>" . mysqli_error($con);
    }


    //select data
    $sql = "SELECT * FROM users";
    $result = mysqli_query($con, $sql);
    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            echo "id: " . $row["id"]. " - Name: " . $row["name"]. " " . $row["email"]. "<br>";
        }
    } else {
        echo "0 results";
    }
    mysqli_close($con);
?>