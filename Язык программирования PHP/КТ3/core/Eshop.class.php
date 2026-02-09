<?php
class Eshop {
    private static ?PDO $db = null;
    public static function init(array $config): void {
        $dsn = "mysql:host={$config['HOST']};dbname={$config['NAME']};charset=utf8mb4";
        try {
            self::$db = new PDO($dsn, $config['USER'], $config['PASS']);
            self::$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            throw new Exception("Ошибка подключения к базе данных: " . $e->getMessage());
        }
    }
    public static function getDb(): PDO {
        return self::$db;
    }
    public static function addItemToCatalog(Book $book): bool {
        $stmt = self::$db->prepare("CALL spAddItemToCatalog(?, ?, ?, ?)");
        return $stmt->execute([
            $book->title,
            $book->author,
            $book->price,
            $book->pubyear
        ]);
    } 
    public static function getItemsFromCatalog(): Iterator {
        $stmt = self::$db->query("CALL spGetCatalog()");
        $books = [];
        while ($row = $stmt->fetch()) {
            $books[] = new Book(
                $row->title,
                $row->author,
                (float)$row->price,
                (int)$row->pubyear,
                (int)$row->id
            );
        }
        return new ArrayIterator($books);
    }
    public static function addItemToBasket(int $itemId, int $quantity = 1): void {
        Basket::add($itemId, $quantity);
    }
    public static function removeItemFromBasket(int $itemId): void {
        Basket::remove($itemId);
    }
    public static function getItemsFromBasket(): array {
        $basket = Basket::getBasket();
        if (count($basket) <= 1) {
            return [];
        }
        $ids = [];
        foreach ($basket as $key => $value) {
            if ($key !== 'order-id') {
                $ids[] = (int)$key;
            }
        }
        if (empty($ids)) {
            return [];
        }
        $idsStr = implode(',', $ids);
        $stmt = self::$db->prepare("CALL spGetItemsForBasket(?)");
        $stmt->execute([$idsStr]);
        $books = [];
        while ($row = $stmt->fetch()) {
            $book = new Book(
                $row->title,
                $row->author,
                (float)$row->price,
                (int)$row->pubyear,
                (int)$row->id
            );
            $books[] = $book;
        }
        return $books;
    }
    public static function saveOrder(Order $order): bool {
        try {
            self::$db->beginTransaction();
            $stmt = self::$db->prepare("CALL spSaveOrder(?, ?, ?, ?, ?)");
            $stmt->execute([
                $order->orderId,
                $order->customer,
                $order->email,
                $order->phone,
                $order->address
            ]);
            $stmt->closeCursor();
            $basket = Basket::getBasket();
            foreach ($basket as $itemId => $quantity) {
                if ($itemId !== 'order-id') {
                    $stmt = self::$db->prepare("CALL spSaveOrderedItems(?, ?, ?)");
                    $stmt->execute([
                        $order->orderId,
                        (int)$itemId,
                        (int)$quantity
                    ]);
                    $stmt->closeCursor();
                }
            }
            self::$db->commit();
            Basket::clear();
            return true;
        } catch (Exception $e) {
            self::$db->rollBack();
            throw $e;
        }
    }
    public static function getOrders(): Iterator {
        $stmt = self::$db->query("CALL spGetOrders()");
        $orders = [];
        while ($row = $stmt->fetch()) {
            $order = new Order(
                $row->customer,
                $row->email,
                $row->phone,
                $row->address,
                $row->order_id,
                (int)$row->id,
                $row->created
            );
            $stmt2 = self::$db->prepare("CALL spGetOrderedItems(?)");
            $stmt2->execute([$order->orderId]);
            $items = [];
            while ($item = $stmt2->fetch()) {
                $items[] = [
                    'title' => $item->title,
                    'author' => $item->author,
                    'pubyear' => $item->pubyear,
                    'price' => $item->price,
                    'quantity' => $item->quantity
                ];
            }
            $stmt2->closeCursor();
            
            $order->setItems($items);
            $orders[] = $order;
        }
        return new ArrayIterator($orders);
    }
    public static function userAdd(User $user): bool {
        $hashedPassword = self::createHash($user->password);
        $stmt = self::$db->prepare("CALL spSaveAdmin(?, ?, ?)");
        return $stmt->execute([
            $user->login,
            $hashedPassword,
            $user->email
        ]);
    }
    public static function userCheck(User $user): bool {
        $stmt = self::$db->prepare("CALL spGetAdmin(?)");
        $stmt->execute([$user->login]);
        $result = $stmt->fetch();
        if ($result) {
            return password_verify($user->password, $result->password);
        }
        return false;
    }
    public static function userGet(User $user): ?User {
        $stmt = self::$db->prepare("CALL spGetAdmin(?)");
        $stmt->execute([$user->login]);
        $result = $stmt->fetch();
        if ($result) {
            return new User(
                $result->login,
                $result->password,
                $result->email,
                (int)$result->id,
                $result->created
            );
        }
        return null;
    }
    public static function createHash(string $password): string {
        return password_hash($password, PASSWORD_DEFAULT);
    }
    public static function isAdmin(): bool {
        return isset($_SESSION['admin']);
    }
    public static function logIn(User $user): bool {
        if (self::userCheck($user)) {
            $userData = self::userGet($user);
            $_SESSION['admin'] = [
                'id' => $userData->id,
                'login' => $userData->login,
                'email' => $userData->email
            ];
            return true;
        }
        return false;
    }
    public static function logOut(): void {
        unset($_SESSION['admin']);
        session_destroy();
    }
}