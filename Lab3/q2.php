<?php
class Bicycle {
    public $brand;
    public $model;
    public $year;
    public $description = "Used bicycle";
    public $weight;

    public function getInfo() {
        return "$this->brand $this->model ($this->year)";
    }

    public function setWeight($weight) {
        $this->weight = $weight;
    }

    public function getWeight($kg = false) {
        if ($kg) {
            return $this->weight / 1000;
        }
        return $this->weight;
    }
}

$b1 = new Bicycle();
$b1->brand = "Giant";
$b1->model = "Escape";
$b1->year = 2023;
$b1->description = "Used bicycle";
$b1->setWeight(12000);

$b2 = new Bicycle();
$b2->brand = "Trek";
$b2->model = "Marlin";
$b2->year = 2024;
$b2->description = "New bicycle";
$b2->setWeight(14000);

foreach ([$b1, $b2] as $bike) {
    echo $bike->getInfo()."<br>";
    echo "Description: ".$bike->description."<br>";
    echo "Weight: ".$bike->getWeight(true)." kg<br>";
    echo "Weight: ".$bike->getWeight()." grams<br><br>";
}
?>
