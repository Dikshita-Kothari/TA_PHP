<!-- Create a webpage which accepts a file and upload it in specified folder on server.  -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="#" enctype="multipart/form-data" method="post">
        <input type="file" name="file" id="file" accept=".jpg,.jpeg,.png" required>
        <input type="submit" value="Upload" name="upload">
    </form>
    <?php
    if (isset($_POST['upload'])) {
        $file = $_FILES['file'];
        echo "<pre>";
        print_r($file);
        echo "<pre>";
        $loc = $file['tmp_name'];
        $name = $file['name'];
        $size = $file['size'];
        //1024*1024
        if ($size < 1048576) {
            if (move_uploaded_file($loc, "uploads/" . $name)) {
                echo "File uploaded successfully: " . $name;
            } else {
                echo "Failed to upload file.";
            }
        } else {
            echo "Invalid size";
        }
    }
    ?>
</body>

</html>