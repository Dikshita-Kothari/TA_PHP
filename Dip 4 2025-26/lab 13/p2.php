<?php
// Lab 14 Practical 2: Partition webpage using include/require/include_once/require_once
?>
<!DOCTYPE html>
<html>
<head>
    <title>Lab 14 - Webpage Partition</title>
</head>
<body>
    <?php include 'header.php'; ?>
    <?php require 'menu.php'; ?>
    <main>
        <h2>Main Content Area</h2>
        <p>This is the main content, referencing Lab 2(4) and Lab 3 sections.</p>
        <?php include_once 'lab2_section.php'; ?>
        <?php require_once 'lab3_section.php'; ?>
    </main>
    <?php include 'footer.php'; ?>
</body>
</html> 