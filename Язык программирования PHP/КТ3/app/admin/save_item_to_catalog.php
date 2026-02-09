<?php
if (!Eshop::isAdmin()) {
    header('Location: /enter');
    exit;
}
$title = Cleaner::str($_POST['title'] ?? '');
$author = Cleaner::str($_POST['author'] ?? '');
$pubyear = Cleaner::uint($_POST['pubyear'] ?? 0);
$price = (float)($_POST['price'] ?? 0);
if (empty($title) || empty($author) || $pubyear == 0 || $price == 0) {
    echo '<p style="color: red;">Все поля обязательны для заполнения!</p>';
    exit;
}
$book = new Book($title, $author, $price, $pubyear);
try {
    Eshop::addItemToCatalog($book);
    header('Location: /admin/add_item_to_catalog?success=1');
} catch (Exception $e) {
    echo '<p style="color: red;">Ошибка при добавлении товара!</p>';
}