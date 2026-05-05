<?php
$title = "Краткая информация о PHP";
$phpVersion = phpversion();     
$iniFile = php_ini_loaded_file();
$displayErrors = ini_get('display_errors');
$extensions = get_loaded_extensions(); 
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

    <p>
        <button onclick="location.href='phpinfo_full.php'">Полная информация phpinfo()</button>
    </p>

    <h2>Системная информация</h2>
    <ul>
        <li>Версия PHP: <strong><?= htmlspecialchars($phpVersion, ENT_QUOTES, 'UTF-8') ?></strong></li>
        <li>Загруженный php.ini: <strong><?= htmlspecialchars($iniFile, ENT_QUOTES, 'UTF-8') ?></strong></li>
        <li>Отображение ошибок: <strong><?= $displayErrors ? 'Включено' : 'Выключено' ?></strong></li>
    </ul>

    <h2>Загруженные расширения (первые 10)</h2>
    <ul>
        <?php
        $firstTen = array_slice($extensions, 0, 10);
        foreach ($firstTen as $extension):
        ?>
            <li><?= htmlspecialchars($extension, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul>
    <p>Всего расширений: <?= count($extensions) ?></p>
</body>
</html>