<?php
// Подключаем файл с функциями и БД
require_once 'auth.php';

$message = '';

// Проверяем, была ли отправлена форма
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($username) && !empty($password)) {
        // Вызываем вашу функцию создания пользователя
        if (create_user($username, $password, $pdo)) {
            $message = "<p style='color: green;'>Успех! Пользователь <b>$username</b> зарегистрирован в базе.</p>";
        } else {
            $message = "<p style='color: red;'>Ошибка: Пользователь с таким логином уже существует.</p>";
        }
    } else {
        $message = "<p style='color: red;'>Заполните все поля!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        .form-container { border: 1px solid #ccc; padding: 20px; width: 300px; border-radius: 8px; }
        input { width: 100%; padding: 8px; margin: 5px 0 15px 0; box-sizing: border-box; }
        button { background: #28a745; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; border-radius: 4px; }
        button:hover { background: #218838; }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Регистрация</h2>
        
        <!-- Вывод сообщений об успехе или ошибке -->
        <?= $message ?>
        
        <!-- Форма отправляется сама на себя (method="POST") -->
        <form method="POST" action="">
            <label>Логин:</label>
            <input type="text" name="username" placeholder="Введите логин" required>
            
            <label>Пароль:</label>
            <input type="password" name="password" placeholder="Введите пароль" required>
            
            <button type="submit">Зарегистрироваться</button>
        </form>
        <br>
        <p style="font-size: 12px; text-align: center;">
            Уже есть аккаунт? <a href="index.php">Войти</a>
        </p>
    </div>

</body>
</html>
