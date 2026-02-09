<?php
class Basket {
    private static array $basket = [];
    private const COOKIE_NAME = 'eshop';
    private const COOKIE_LIFETIME = 86400 * 30; // 30 дней
    public static function init(): void {
        if (isset($_COOKIE[self::COOKIE_NAME])) {
            self::read();
        } else {
            self::create();
        }
    }
    public static function add(int $itemId, int $quantity = 1): void {
        if (!isset(self::$basket['order-id'])) {
            self::$basket['order-id'] = self::generateOrderId();
        }
        if (isset(self::$basket[$itemId])) {
            self::$basket[$itemId] += $quantity;
        } else {
            self::$basket[$itemId] = $quantity;
        }
        self::save();
    }
    public static function remove(int $itemId): void {
        if (isset(self::$basket[$itemId])) {
            unset(self::$basket[$itemId]);
            self::save();
        }
    }
    public static function save(): void {
        setcookie(
            self::COOKIE_NAME,
            serialize(self::$basket),
            time() + self::COOKIE_LIFETIME,
            '/'
        );
    }
    public static function create(): void {
        self::$basket = ['order-id' => self::generateOrderId()];
        self::save();
    }
    public static function read(): void {
        self::$basket = unserialize($_COOKIE[self::COOKIE_NAME]);
    }
    public static function getBasket(): array {
        return self::$basket;
    }
    public static function getOrderId(): string {
        return self::$basket['order-id'] ?? '';
    }
    public static function clear(): void {
        self::$basket = [];
        setcookie(self::COOKIE_NAME, '', time() - 3600, '/');
    }
    public static function getItemsCount(): int {
        return count(self::$basket) - 1;
    }
    public static function getTotalSum(array $items): float {
        $sum = 0;
        foreach ($items as $item) {
            $sum += $item->price * self::$basket[$item->id];
        }
        return $sum;
    }
    private static function generateOrderId(): string {
        return uniqid('order_', true);
    }
}