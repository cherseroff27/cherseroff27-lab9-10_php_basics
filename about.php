<?php
$pageTitle = "Информация о разработчике";
$filePath = __DIR__ . '/about.txt';

if (file_exists($filePath)) {
    $content = file_get_contents($filePath);
} else {
    $content = null;
}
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

    <p>Содержимое файла:</p>
    
    <?php if ($content !== null): ?>
        <pre><?= htmlspecialchars($content, ENT_QUOTES, 'UTF-8') ?></pre>
    <?php else: ?>
        <p style="color: red;">Ошибка: файл about.txt не найден.</p>
    <?php endif; ?>
</body>
</html>