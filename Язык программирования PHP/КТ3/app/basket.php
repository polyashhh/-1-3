<p>Вернуться в <a href='/catalog'>каталог</a></p>
<h1>Ваша корзина</h1>
<?php
$items = Eshop::getItemsFromBasket();
$basket = Basket::getBasket();
?>
<table>
<tr>
    <th>N п/п</th>
    <th>Название</th>
    <th>Автор</th>
    <th>Год издания</th>
    <th>Цена, руб.</th>
    <th>Количество</th>
    <th>Удалить</th>
</tr>
<?php 
$i = 1;
$totalSum = 0;
foreach ($items as $item): 
    $quantity = $basket[$item->id];
    $totalSum += $item->price * $quantity;
?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= htmlspecialchars($item->title) ?></td>
    <td><?= htmlspecialchars($item->author) ?></td>
    <td><?= $item->pubyear ?></td>
    <td><?= number_format($item->price, 2, '.', ' ') ?></td>
    <td><?= $quantity ?></td>
    <td>
        <a href='/remove_item_from_basket?id=<?= $item->id ?>'>удалить</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
<p>Всего товаров в корзине на сумму: <?= number_format($totalSum, 2, '.', ' ') ?> руб.</p>
<?php if (count($items) > 0): ?>
<div style="text-align:center">
    <input type="button" value="Оформить заказ!"
           onclick="location.href='/create_order'" />
</div>
<?php endif; ?>