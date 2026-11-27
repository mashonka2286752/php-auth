<?php

// Подключаем файл с функциями авторизации
require_once 'auth.php';

echo "<h2>Тест-кейсы</h2>";

// Создаём тестового пользователя
create_user("testuser", "correctpass", $pdo);

// Тест 1: пустой логин
echo "<h3>Тест 1: пустой логин</h3>";
$stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
$stmt->execute([""]);
echo !$stmt->fetch() ? "Пройден: пустой логин не найден<br>" : "Провален<br>";

// Тест 2: пустой пароль
echo "<h3>Тест 2: пустой пароль</h3>";
$stmt = $pdo->prepare("SELECT password_hash, salt FROM users WHERE username = ?");
$stmt->execute(["testuser"]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$hash = hash('sha256', "" . $user['salt']);
echo $hash !== $user['password_hash'] ? "Пройден: пустой пароль не подошёл<br>" : "Провален<br>";

// Тест 3: чужой пароль
echo "<h3>Тест 3: чужой пароль</h3>";
$stmt = $pdo->prepare("SELECT password_hash, salt FROM users WHERE username = ?");
$stmt->execute(["testuser"]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$hash = hash('sha256', "wrongpass" . $user['salt']);
echo $hash !== $user['password_hash'] ? "Пройден: чужой пароль не подошёл<br>" : "Провален<br>";

// Тест 4: регистр логина
echo "<h3>Тест 4: регистр логина (CAPS)</h3>";
create_user("TestUser", "pass123", $pdo); 
$stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
$stmt->execute(["TestUser"]);
$user1 = $stmt->fetch();
$stmt->execute(["testuser"]);
$user2 = $stmt->fetch();
if ($user1 && $user2 && $user1['user_id'] !== $user2['user_id']) {
    echo "Пройден: TestUser и testuser — разные пользователи<br>";
} else {
    echo "Провален (или БД нечувствительна к регистру)<br>";
}

// Тест 5: проверка времени
echo "<h3>Тест 5: проверка времени</h3>";
$stmt = $pdo->prepare("SELECT created_at, last_login FROM users WHERE username = ?");
$stmt->execute(["testuser"]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Создан: " . $user['created_at'] . "<br>";
echo "Вход до теста: " . ($user['last_login'] ?? 'NULL') . "<br>";

authenticate("testuser", "correctpass", $pdo);

$stmt->execute(["testuser"]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Вход после теста: " . ($user['last_login'] ?? 'NULL') . "<br>";
echo $user['last_login'] !== null ? "Пройден: время входа обновилось<br>" : "Провален<br>";

?>
