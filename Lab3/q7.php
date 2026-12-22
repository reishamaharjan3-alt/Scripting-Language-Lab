<?php
interface Shape {
    public function calculateArea();
}

class Circle implements Shape {
    public $radius;

    public function __construct($radius) {
        $this->radius = $radius;
    }

    public function calculateArea() {
        return pi() * $this->radius * $this->radius;
    }
}

class Square implements Shape {
    public $side;

    public function __construct($side) {
        $this->side = $side;
    }

    public function calculateArea() {
        return $this->side * $this->side;
    }
}

$circle = new Circle(5);
$square = new Square(4);

echo "<h3>Circle</h3>";
echo "Radius: ".$circle->radius."<br>";
echo "Area: ".round($circle->calculateArea(), 2);

echo "<h3>Square</h3>";
echo "Side: ".$square->side."<br>";
echo "Area: ".$square->calculateArea();
?>