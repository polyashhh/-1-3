<?php
$customer = Cleaner::str($_POST['customer'] ?? '');
$email = Cleaner::str($_POST['email'] ?? '');
$phone = Cleaner::str($_POST['phone'] ?? '');
$address = Cleaner::str($_POST['address'] ?? '');
if (empty($customer) || empty($email) || empty($phone) || empty($address)) {
    echo '<p style="color: red;">Все поля обязательны для заполнения!</p>';
    echo '<p><a href="/create_order">Вернуться к форме</a></p>';
    exit;
}
$orderId = Basket::getOrderId();
$order = new Order($customer, $email, $phone, $address, $orderId);
try {
    Eshop::saveOrder($order);
    echo '<h2>Спасибо за заказ!</h2>';
    echo '<p><a href="/catalog">Вернуться в каталог</a></p>';
} catch (Exception $e) {
    echo '<p style="color: red;">Ошибка при оформлении заказа!</p>';
    echo '<p><a href="/create_order">Попробовать снова</a></p>';
}