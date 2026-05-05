<?php
$pageTitle = "Hello World";
$greeting = "Hello World!";
$currentDateTime = date('d.m.Y H:i:s');
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav>
        <button onclick="location.href='index.php'">← Назад к списку заданий</button>
    </nav>

    <h1><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></h1>

    <p>Приветствие: <?= htmlspecialchars($greeting, ENT_QUOTES, 'UTF-8') ?> </p>
    <p>Текущая дата и время на сервере: <strong><?= htmlspecialchars($currentDateTime, ENT_QUOTES, 'UTF-8') ?></strong></p>
</body>
</html>