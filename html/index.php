<?php
// Устанавливаем заголовки для UTF-8 в самом начале
header('Content-Type: text/html; charset=utf-8');

echo "<!DOCTYPE html>";
echo "<html lang='ru'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<title>LEMP Stack Test</title>";
echo "</head>";
echo "<body>";

echo "<h1>🚀 LEMP Stack в Docker работает!</h1>";
echo "<p>Веб-сервер: " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
echo "<p>PHP версия: " . phpversion() . "</p>";

// Параметры подключения
$host = 'mysql';
$db   = 'app_db';
$user = 'root';
$pass = 'root_password';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// Пробуем подключиться как root
echo "<h2>Попытка подключения как root:</h2>";
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    echo "<p style='color: green;'>✅ Успешное подключение как root!</p>";
    
    // Проверяем кодировку соединения
    $charsetResult = $pdo->query("SHOW VARIABLES LIKE 'character_set_connection'")->fetch();
    echo "<p>Кодировка соединения: " . $charsetResult['Value'] . "</p>";
    
    // Показываем базы данных
    $stmt = $pdo->query("SHOW DATABASES");
    $databases = $stmt->fetchAll();
    
    echo "<h3>Базы данных:</h3>";
    echo "<ul>";
    foreach ($databases as $db) {
        echo "<li>" . htmlspecialchars($db['Database']) . "</li>";
    }
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Ошибка подключения root: " . $e->getMessage() . "</p>";
}

// Пробуем подключиться как app_user
echo "<h2>Попытка подключения как app_user:</h2>";
try {
    $user = 'app_user';
    $pass = 'app_password';
    
    $pdo = new PDO($dsn, $user, $pass, $options);
    echo "<p style='color: green;'>✅ Успешное подключение как app_user!</p>";
    
    // Показываем таблицы
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll();
    
    echo "<h3>Таблицы в app_db:</h3>";
    if ($tables) {
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>" . htmlspecialchars($table['Tables_in_app_db']) . "</li>";
        }
        echo "</ul>";
        
        // Показываем данные из users
        $stmt = $pdo->query("SELECT * FROM users");
        $users = $stmt->fetchAll();
        
        if ($users) {
            echo "<h3>Данные из таблицы users:</h3>";
            echo "<table border='1' style='border-collapse: collapse;'>";
            echo "<tr><th>ID</th><th>Имя</th><th>Email</th><th>Создан</th></tr>";
            foreach ($users as $user) {
                echo "<tr>";
                echo "<td>{$user['id']}</td>";
                echo "<td>" . htmlspecialchars($user['name']) . "</td>";
                echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                echo "<td>{$user['created_at']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    } else {
        echo "<p>Таблицы не найдены</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Ошибка подключения app_user: " . $e->getMessage() . "</p>";
}

echo "</body>";
echo "</html>";
?>
