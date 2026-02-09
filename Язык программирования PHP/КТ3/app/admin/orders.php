<?php
if (!Eshop::isAdmin()) {
    header('Location: /enter');
    exit;
}
?>
<h1>Поступившие заказы:</h1>
<a href='/admin'>Назад в админку</a>
<hr>
<?php
$orders = Eshop::getOrders();
foreach ($orders as $order):
    $totalSum = 0;
?>
<h2>Заказ номер: <?= htmlspecialchars($order->orderId) ?></h2>
<p><b>Заказчик</b>: <?= htmlspecialchars($order->customer) ?></p>
<p><b>Email</b>: <?= htmlspecialchars($order->email) ?></p>
<p><b>Телефон</b>: <?= htmlspecialchars($order->phone) ?></p>
<p><b>Адрес доставки</b>: <?= htmlspecialchars($order->address) ?></p>
<p><b>Дата размещения заказа</b>: <?= $order->created ?></p>
<h3>Купленные товары:</h3>
<table>
<tr>
    <th>N п/п</th>
    <th>Название</th>
    <th>Автор</th>
    <th>Год издания</th>
    <th>Цена, руб.</th>
    <th>Количество</th>
</tr>
<?php 
$i = 1;
foreach ($order->items as $item): 
    $totalSum += $item['price'] * $item['quantity'];
?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= htmlspecialchars($item['title']) ?></td>
    <td><?= htmlspecialchars($item['author']) ?></td>
    <td><?= $item['pubyear'] ?></td>
    <td><?= number_format($item['price'], 2, '.', ' ') ?></td>
    <td><?= $item['quantity'] ?></td>
</tr>
<?php endforeach; ?>
</table>
<p>Всего товаров в заказе на сумму: <?= number_format($totalSum, 2, '.', ' ') ?> руб.</p>
<hr>
<?php endforeach; ?>