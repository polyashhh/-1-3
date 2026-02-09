<?php
$itemId = Cleaner::uint($_GET['id'] ?? 0);
if ($itemId > 0) {
    Eshop::removeItemFromBasket($itemId);
}
header('Location: /basket');