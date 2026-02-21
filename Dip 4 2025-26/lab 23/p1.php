<?php

    $con = mysqli_connect("localhost", "root", "", "students");

    if(!$con){
        die("Connection failed: " . mysqli_connect_error());
    }

    //update data
    $updateQuery = "UPDATE user SET email = email WHERE name = 'rahul'";
    if(mysqli_query($con, $updateQuery)){
        echo "updated successfully.";
    } else {
        echo "Error updating salaries: " . mysqli_error($con);
    }

    $deleteQuery = "DELETE FROM user WHERE name = 'rahul'";
    if(mysqli_query($con, $deleteQuery)){
        echo "records deleted successfully.";
    } else {
        echo "Error deleting records: " . mysqli_error($con);
    }

?>