<?php
session_start();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_input = $_POST['captcha_input'] ?? '';
    if (!empty($user_input) && isset($_SESSION['captcha']) && $user_input === $_SESSION['captcha']) {
        $message = "<b style='color:green;'>Корректно!</b>";
        unset($_SESSION['captcha']);
    } else {
        $message = "<b style='color:red;'>Не корректно. Попробуйте еще раз.</b>";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Проверка CAPTCHA</title>
</head>
<body>
    <h2>Введите текст с картинки</h2>
    <form method="POST">
        <div>
            <img src="captcha.php?r=<?php echo time(); ?>" alt="Captcha">
        </div>
        <br>
        <input type="text" name="captcha_input" required autofocus>
        <button type="submit">Проверить</button>
    </form>
    <?php if ($message): ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>
</body>
</html>