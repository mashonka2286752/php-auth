<?php
// Подключаем файл с функциями и базой данных
require_once 'auth.php';

$message = '';

// Проверяем, была ли отправлена форма
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Если поля не пустые, пробуем авторизоваться
    if (!empty($username) && !empty($password)) {
        // Вызываем функцию авторизации
        if (authenticate($username, $password, $pdo)) {
            $_SESSION['user'] = $username;
            $message = "<p style='color: green;'>Вы успешно вошли как <b>" . htmlspecialchars($username) . "</b>!</p>";
        } else {
            $message = "<p style='color: red;'>Неверный логин или пароль.</p>";
        }
    } else {
        $message = "<p style='color: orange;'>Заполните все поля!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Авторизация</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f9; display: flex; justify-content: center; padding-top: 50px; }
        .login-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #218838; }
    </style>
</head>
<body>

<div class="login-box">
    <h2 style="text-align: center;">Вход в систему</h2>
    
    <!-- Вывод сообщений -->
    <?= $message ?>

    <!-- Сама форма -->
    <form method="POST" action="">
        <label>Логин:</label>
        <input type="text" name="username" placeholder="Введите логин" required>
        
        <label>Пароль:</label>
        <input type="password" name="password" placeholder="Введите пароль" required>
        
        <button type="submit">Войти</button>
    </form>
</div>

</body>
</html>
