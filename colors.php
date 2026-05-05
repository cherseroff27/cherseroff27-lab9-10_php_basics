<?php
$pageTitle = "Таблица цветов";
$colors = [
    "Red"      => "#FF0000",
    "Blue"     => "#0000FF",
    "Green"    => "#008000",
    "Yellow"   => "#FFFF00",
    "Orange"   => "#FFA500",
    "Purple"   => "#800080",
    "Black"    => "#000000",
    "White"    => "#FFFFFF",
    "Gray"     => "#808080",
    "Pink"     => "#FFC0CB",
    "Tomato"   => "#FF6347",
    "DodgerBlue" => "#1E90FF",
    "Lime"     => "#00FF00",
    "Cyan"     => "#00FFFF",
    "Magenta"  => "#FF00FF",
];

function getTextColor($hex) {
    $hex = ltrim($hex, '#');
    
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));
    
    $brightness = ($r * 0.299 + $g * 0.587 + $b * 0.114);
    
    return ($brightness < 128) ? '#FFFFFF' : '#000000';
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

    <p>Таблица возможных цветов HTML:</p>
    
    <?php
    echo '<table border="1">';
    $counter = 0;
    $cellsPerRow = 5;

    foreach ($colors as $name => $hex) {
        if ($counter % $cellsPerRow == 0) {
            echo '<tr>';
        }
        
        $textColor = getTextColor($hex);
        echo '<td style="background-color: ' . htmlspecialchars($hex, ENT_QUOTES, 'UTF-8') . '; color: ' . $textColor . '; padding: 10px;">';
        echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        echo '</td>';

        $counter++;
        if ($counter % $cellsPerRow == 0) {
            echo '</tr>';
        }
    }

    if ($counter % $cellsPerRow != 0) {
    echo '</tr>';
    }

    echo '</table>';
    ?>
</body>
</html>