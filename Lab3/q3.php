<?php
class Student {
    public $name, $surname, $country;
    private $tuition = 50000;
    protected $indexNumber = 101;

    public function getName() {
        return $this->name;
    }

    public function getSurname() {
        return $this->surname;
    }

    public function helloWorld() {
        return "Hello World";
    }

    protected function helloFamily() {
        return "Hello Family";
    }

    private function helloMe() {
        return "Hello me!";
    }

    private function getTuition() {
        echo "Tuition: ".$this->tuition."<br>";
    }

    public function display() {
        echo $this->helloFamily()."<br>";
        echo $this->helloMe()."<br>";
        $this->getTuition();
    }
}

class PartTimeStudent extends Student {
    public function helloParent() {
        return $this->helloFamily();
    }
}

$s = new Student();
$s->name = "Ram";
$s->surname = "Sharma";
$s->country = "Nepal";

echo "<h3>Student Information</h3>";
echo $s->getName()." ".$s->getSurname()."<br>";
echo $s->country."<br>";
echo $s->helloWorld()."<br>";
$s->display();

$p = new PartTimeStudent();
$p->name = "Sita";
$p->surname = "Maharjan";
$p->country = "Nepal";

echo "<h3>Part Time Student</h3>";
echo $p->getName()." ".$p->getSurname()."<br>";
echo $p->country."<br>";
echo $p->helloWorld()."<br>";
echo $p->helloParent()."<br>";
$p->display();
?>