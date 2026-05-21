<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завдання 2 - Метод GET</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; font-size: 18px; }
        .result { background-color: #f9f9f9; padding: 15px; border: 1px solid #ccc; width: 300px; }
    </style>
</head>
<body>

    <h2>Обчислення з адресного рядка (GET)</h2>

    <?php
   
    $a = isset($_GET['a']) ? (int)$_GET['a'] : 10;
    $b = isset($_GET['b']) ? (int)$_GET['b'] : 5;

    echo "<div class='result'>";
    echo "<b>Отримані числа:</b> a = $a, b = $b <hr>";

   
    echo "Сума ($a + $b) = " . ($a + $b) . "<br>";
    echo "Різниця ($a - $b) = " . ($a - $b) . "<br>";
    echo "Добуток ($a * $b) = " . ($a * $b) . "<br>";

   
    if ($b != 0) {
        echo "Частка ($a / $b) = " . ($a / $b) . "<br>";
    } else {
        echo "Частка ($a / $b) = Ділення на нуль!<br>";
    }
    
    echo "</div>";
    ?>

  

</body>
</html>