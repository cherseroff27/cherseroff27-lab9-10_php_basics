<?php
$title = "Лабораторная работа №9-10";
$scripts = [
    ["name" => "Информация о PHP", "file" => "phpinfo.php"],
    ["name" => "Hello World", "file" => "hello.php"],
    ["name" => "Информация о разработчике", "file" => "about.php"],
    ["name" => "Таблица возможных цветов HTML", "file" => "colors.php"],
    ["name" => "Таблица умножения", "file" => "multiply.php"],
];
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

    <h1><?= $title ?></h1>
    <ul>
        <?php foreach ($scripts as $script): ?>
            <li>
                <a href="<?= htmlspecialchars($script['file'], ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($script['name'], ENT_QUOTES, 'UTF-8') ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>