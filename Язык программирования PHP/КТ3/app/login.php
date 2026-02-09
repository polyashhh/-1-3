<?php
$login = Cleaner::str($_POST['login'] ?? '');
$password = Cleaner::str($_POST['password'] ?? '');
if (empty($login) || empty($password)) {
    header('Location: /enter?error=1');
    exit;
}
$user = new User($login, $password);
if (Eshop::logIn($user)) {
    header('Location: /admin');
} else {
    header('Location: /enter?error=1');
}