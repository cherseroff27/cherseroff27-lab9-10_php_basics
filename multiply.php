<?php
$pageTitle = "Таблица умножения";
$size = 10;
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

    <p>Таблица умножения:</p>
    
    <?php
    echo '<table border="1">';
    echo '<tr>';
    echo '<th></th>';
    
    for ($j = 1; $j <= $size; $j++) {
        echo '<th>' . $j . '</th>';
    }

    echo '</tr>';

    for ($i = 1; $i <= $size; $i++) {
        echo '<tr>';
        
        echo '<th>' . $i . '</th>';
        
        for ($j = 1; $j <= $size; $j++) {
            $result = $i * $j;
            $bgColor = ($i == $j) ? '#ffff99' : '#f0f0f0';
            
            echo '<td style="background-color: ' . $bgColor . '; padding: 8px; text-align: center;">';
            echo $result;
            echo '</td>';
        }
        
        echo '</tr>';
    }

    echo '</table>';
    ?>
</body>
</html>