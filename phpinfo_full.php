<?php
$title = "Полная информация о PHP";
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav>
        <button onclick="location.href='index.php'">← Назад к списку заданий</button>
    </nav>

    <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>

    <?php phpinfo() ?>
</body>
</html>