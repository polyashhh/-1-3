<?php
if (!Eshop::isAdmin()) {
    header('Location: /enter');
    exit;
}
$login = Cleaner::str($_POST['login'] ?? '');
$password = Cleaner::str($_POST['password'] ?? '');
$email = Cleaner::str($_POST['email'] ?? '');
if (empty($login) || empty($password) || empty($email)) {
    echo '<p style="color: red;">Все поля обязательны для заполнения!</p>';
    exit;
}
$user = new User($login, $password, $email);
try {
    Eshop::userAdd($user);
    header('Location: /admin/create_user?success=1');
} catch (Exception $e) {
    echo '<p style="color: red;">Ошибка при добавлении пользователя!</p>';
}