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
        <input type="text" name="id" id="">
        <input type="file" name="file" id="file" accept=".jpg" required>
        <input type="submit" value="Upload" name="upload">
    </form>
    <?php
    if (isset($_POST['upload'])) {
        $id = $_POST['id'];
        $file = $_FILES['file'];

        echo "<pre>";
        print_r($file);
        echo "<pre>";

        $loc = $file['tmp_name'];
        $name = $file['name'];
        $size = $file['size'];
        $ext = explode('.', $name);
        $name = $id . "." . $ext[1];
        if (file_exists("uploads/" . $name)) {
            unlink("uploads/" . $name);
        }
        if (move_uploaded_file($loc, "uploads/" . $name)) {
                echo "File uploaded successfully: " . $name;
                echo "<img src='uploads/" . $name . "' alt='Uploaded Image' style='width: 200px; height: auto;'>";
            } else {
                echo "Failed to upload file.";
            }
    }
    ?>
</body>

</html>