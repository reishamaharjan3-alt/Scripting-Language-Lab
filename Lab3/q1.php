<?php
interface Vehicle {
    public function startEngine();
    public function stopEngine();
}

class Car implements Vehicle {
    private $make;
    private $model;
    private $year;

    public function setMake($make) {
        $this->make = $make;
    }

    public function getMake() {
        return $this->make;
    }

    public function setModel($model) {
        $this->model = $model;
    }

    public function getModel() {
        return $this->model;
    }

    public function setYear($year) {
        $this->year = $year;
    }

    public function getYear() {
        return $this->year;
    }

    public function start() {
        echo "Car started.<br>";
    }

    public function displayInfo() {
        echo "Make: " . $this->make . "<br>";
        echo "Model: " . $this->model . "<br>";
        echo "Year: " . $this->year . "<br>";
    }

    public function getDescription() {
        return "This is a car.";
    }

    public function startEngine() {
        echo "Engine started.<br>";
    }

    public function stopEngine() {
        echo "Engine stopped.<br>";
    }
}

class ElectricCar extends Car {
    public $batteryCapacity;

    public function charge() {
        echo "Electric car charging.<br>";
    }

    public function getDescription() {
        return "This is an electric car.";
    }
}

$car = new Car();
$car->setMake("Toyota");
$car->setModel("Corolla");
$car->setYear(2024);

echo "<h3>Car Information</h3>";
$car->start();
$car->displayInfo();
echo $car->getDescription() . "<br>";
$car->startEngine();
$car->stopEngine();

$electric = new ElectricCar();
$electric->setMake("Tesla");
$electric->setModel("Model 3");
$electric->setYear(2025);
$electric->batteryCapacity = 75;

echo "<h3>Electric Car Information</h3>";
$electric->displayInfo();
echo "Battery Capacity: " .
     $electric->batteryCapacity . " kWh<br>";
echo $electric->getDescription() . "<br>";
$electric->charge();
?>