<?php

$database = [];

// Генерируем случайную соль
function generate_salt() {
    return bin2hex(random_bytes(16));
}

//Хеширует пароль с солью
function hash_password($password, $salt) {
    // Объединяем пароль и соль в одну строку
    $password_with_salt = $password . $salt;
    // Создаём SHA-256 хеш
    $hashed = hash('sha256', $password_with_salt);
    return $hashed;
}

 //Регистрация нового пользователя
function register($username, $password, &$database) {
    if (array_key_exists($username, $database)) {
        echo "Пользователь '{$username}' уже существует!<br>";
        return false;
    }

    // Генерируем случайную соль для этого пользователя
    $salt = generate_salt();

    // Хешируем пароль с солью
    $password_hash = hash_password($password, $salt);

    // Сохраняем данные в бд
    $database[$username] = [
        "password_hash" => $password_hash,  // хеш пароля
        "salt"          => $salt,            // соль
        "created_at"    => date("Y-m-d H:i:s") // текущая дата и время
    ];

    echo "Пользователь '{$username}' успешно зарегистрирован!<br>";
    return true;
}

//Проверка пароля при входе (аутентификация)
function authenticate($username, $password, $database) {
    // Проверяем, существует ли пользователь в БД
    if (!array_key_exists($username, $database)) {
        echo "Пользователь '{$username}' не найден!<br>";
        return false;
    }

    // Получаем данные пользователя из БД
    $user_data = $database[$username];

    // Получаем соль этого пользователя
    $salt = $user_data["salt"];

    // Хешируем введённый пароль с той же солью
    $password_hash = hash_password($password, $salt);

    // Сравниваем хеши
    if ($password_hash === $user_data["password_hash"]) {
        echo "Добро пожаловать, {$username}!<br>";
        return true;
    } else {
        echo "Неверный пароль!<br>";
        return false;
    }
}


// Пример использования
echo "Регистрация<br>";
register("alice", "mysecretpassword123", $database);
register("bob", "mysecretpassword123", $database); // тот же пароль, но соль будет другой

echo "<brБаза данных<br>";
// Цикл по всем элементам массива
foreach ($database as $username => $data) {
    echo "<br>Пользователь: {$username}<br>";
    echo "  Хеш пароля: {$data['password_hash']}<br>";
    echo "  Соль: {$data['salt']}<br>";
    echo "  Создан: {$data['created_at']}<br>";
}

echo "<br>Авторизация<br>";
authenticate("alice", "mysecretpassword123", $database); // правильный пароль
authenticate("alice", "wrongpassword", $database);        // неправильный пароль
authenticate("bob", "mysecretpassword123", $database);    // правильный пароль

?>
