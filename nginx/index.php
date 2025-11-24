<!DOCTYPE html>
<html>
<head>
    <title>LEMP Stack в Docker</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .info { background: #f4f4f4; padding: 20px; border-radius: 5px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>🚀 LEMP Stack в Docker работает!</h1>
    
    <div class="info">
        <h2>Информация о сервере:</h2>
        <p><strong>Веб-сервер:</strong> <?php echo $_SERVER['SERVER_SOFTWARE']; ?></p>
        <p><strong>PHP версия:</strong> <?php echo phpversion(); ?></p>
        <p><strong>Сервер:</strong> <?php echo $_SERVER['SERVER_NAME']; ?></p>
    </div>

    <h2>Проверка подключения к MySQL:</h2>
    <?php
    try {
        $pdo = new PDO(
            'mysql:host=mysql;dbname=app_db', 
            'app_user', 
            'app_password'
        );
        
        echo "<p style='color: green;'>✅ Подключение к MySQL успешно!</p>";
        
        // Получаем данные из тестовой таблицы
        $stmt = $pdo->query("SELECT * FROM users");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if ($users) {
            echo "<h3>Тестовые данные из БД:</h3>";
            echo "<table>";
            echo "<tr><th>ID</th><th>Имя</th><th>Email</th><th>Создан</th></tr>";
            foreach ($users as $user) {
                echo "<tr>";
                echo "<td>{$user['id']}</td>";
                echo "<td>{$user['name']}</td>";
                echo "<td>{$user['email']}</td>";
                echo "<td>{$user['created_at']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        
    } catch (PDOException $e) {
        echo "<p style='color: red;'>❌ Ошибка подключения к MySQL: " . $e->getMessage() . "</p>";
    }
    ?>

    <h2>Проверка PHP:</h2>
    <?php
    // Простой тест PHP
    $test_array = ['LEMP', 'Docker', 'Nginx', 'MySQL', 'PHP'];
    echo "<p>Тестовый массив: " . implode(', ', $test_array) . "</p>";
    echo "<p>Текущая дата: " . date('Y-m-d H:i:s') . "</p>";
    ?>
</body>
</html>
