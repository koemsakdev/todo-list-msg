<?php
$base_url = '/todo-list';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List MSG</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="shortcut icon" href="assets/to-do-list.png" type="image/x-icon">
    <link rel="stylesheet" href="<?= $base_url ?>/style/style.css">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Material Icons (Outlined style) -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Battambang:wght@100;300;400;700;900&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Sora', 'Battambang', serif;
        }
    </style>
</head>

<body>
    <?php include $view; ?>

    <!-- Add Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="<?= $base_url ?>/script/script.js"></script>
</body>

</html>