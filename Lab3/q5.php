<?php
interface HasInfo {
    public function getInfo();
}

class Address implements HasInfo {
    public $street, $number, $city;

    public function __construct($street, $number, $city) {
        $this->street = $street;
        $this->number = $number;
        $this->city = $city;
    }

    public function getInfo() {
        return "Address: street $this->street, 
        number $this->number, city $this->city";
    }
}

class Phone implements HasInfo {
    public $prefix, $number;

    public function __construct($prefix, $number) {
        $this->prefix = $prefix;
        $this->number = $number;
    }

    public function getInfo() {
        return "Number: $this->prefix / $this->number";
    }
}

class User implements HasInfo {
    public $name, $surname;
    private $address, $phone;

    public function __construct($name, $surname, $address, $phone) {
        $this->name = $name;
        $this->surname = $surname;
        $this->address = $address;
        $this->phone = $phone;
    }

    public function getInfo() {
        return "User: $this->name $this->surname<br>" .
        $this->address->getInfo()."<br>" .
        $this->phone->getInfo();
    }
}

$address = new Address("Panga", 10, "Kathmandu");
$phone = new Phone("+977", "9800000000");
$user = new User("Ram", "Sharma", $address, $phone);

echo $user->getInfo();
?>