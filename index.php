<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мій сайт</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'layout/header.php'; ?>

<div class="wrapper">
    <?php include 'layout/aside.php'; ?>

    <?php
    $action = $_GET['action'] ?? '';
    $views = ['about'];

    if (in_array($action, $views)) {
        include "views/$action.php";
    } else {
        include 'views/main.php';
    }
    ?>
</div>

<?php include 'layout/footer.php'; ?>

</body>
</html>
