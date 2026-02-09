<?php
if (Eshop::isAdmin()) {
    Eshop::logOut();
    echo '<h2>Вы успешно вышли из системы</h2>';
}