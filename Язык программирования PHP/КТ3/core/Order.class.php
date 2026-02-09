<?php
class Order {
    public int $id;
    public string $orderId;
    public string $customer;
    public string $email;
    public string $phone;
    public string $address;
    public string $created;
    public array $items = [];
    public function __construct(
        string $customer = '',
        string $email = '',
        string $phone = '',
        string $address = '',
        string $orderId = '',
        int $id = 0,
        string $created = ''
    ) {
        $this->customer = $customer;
        $this->email = $email;
        $this->phone = $phone;
        $this->address = $address;
        $this->orderId = $orderId;
        $this->id = $id;
        $this->created = $created;
    }
    public function setItems(array $items): void {
        $this->items = $items;
    }
}