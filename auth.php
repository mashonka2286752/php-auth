<?php

// Подключение к БД
$pdo = new PDO("mysql:host=localhost;dbname=auth_db", 'root', '');

// Генерируем случайную соль
function generate_salt() {
    return bin2hex(random_bytes(16));
}

// Хеширует пароль с солью
function hash_password($password, $salt) {
    return hash('sha256', $password . $salt);
}

// Метод создания строки (регистрация пользователя)
function create_user($username, $password, $pdo) {
    // Проверяем, есть ли уже такой пользователь
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    
    if ($stmt->fetch()) {
        echo "Пользователь '$username' уже существует!<br>";
        return false;
    }
    
    // Генерируем соль и хеш
    $salt = generate_salt();
    $password_hash = hash_password($password, $salt);
    
    // Создаём строку в БД (INSERT)
    $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, salt) VALUES (?, ?, ?)");
    $stmt->execute([$username, $password_hash, $salt]);
    
    echo "Пользователь '$username' успешно зарегистрирован!<br>";
    return true;
}

// Авторизация (проверка пароля при входе)
function authenticate($username, $password, $pdo) {
    // Ищем пользователя в БД
    $stmt = $pdo->prepare("SELECT password_hash, salt FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        echo "Пользователь '$username' не найден!<br>";
        return false;
    }
    
    // Хешируем введённый пароль с солью из БД
    $password_hash = hash_password($password, $user['salt']);
    
    // Сравниваем хеши
    if ($password_hash === $user['password_hash']) {
        echo "Добро пожаловать, $username!<br>";
        
        // Обновляем время последнего входа
        $pdo->prepare("UPDATE users SET last_login = NOW() WHERE username = ?")
            ->execute([$username]);
        
        return true;
    } else {
        echo "Неверный пароль!<br>";
        return false;
    }
}

?>
