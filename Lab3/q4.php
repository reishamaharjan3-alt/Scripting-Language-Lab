<?php
class Product {
    private $description, $quantity, $price;

    public function __construct($description, $quantity, $price) {
        if (!is_string($description) ||
            !is_numeric($quantity) ||
            !is_numeric($price)) {
            die("Error: Invalid input.");
        }

        $this->description = $description;
        $this->quantity = $quantity;
        $this->price = $price;
    }

    public function setDescription($description) {
        $this->description = $description;
    }

    public function getDescription() {
        return $this->description;
    }

    public function setQuantity($quantity) {
        $this->quantity = $quantity;
    }

    public function getQuantity() {
        return $this->quantity;
    }

    public function setPrice($price) {
        $this->price = $price;
    }

    public function getPrice() {
        return $this->price;
    }

    public function calculatePrice() {
        return $this->quantity * $this->price;
    }
}

$p = new Product("Notebook", 5, 100);

echo "Description: ".$p->getDescription()."<br>";
echo "Quantity: ".$p->getQuantity()."<br>";
echo "Price: ".$p->getPrice()."<br>";
echo "Total Price: ".$p->calculatePrice();
?>