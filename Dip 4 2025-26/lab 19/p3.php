<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        echo (isset($_COOKIE['set']))?$_COOKIE['set']:"Hello";
    ?>
    <form action="">
        <input type="submit" value="set cookie" name="sb">
    </form>
    <?php
        if(isset($_GET['sb']))
            setcookie("set","Welcome");
    ?>
</body>
</html>