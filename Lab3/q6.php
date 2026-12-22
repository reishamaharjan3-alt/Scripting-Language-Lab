<?php
class User {
    protected $name, $surname, $username;
    protected $is_admin = false;

    public function __construct($name, $surname, $username) {
        $this->name = $name;
        $this->surname = $surname;
        $this->username = $username;
    }

    public function isAdmin() {
        return $this->is_admin;
    }

    public function fullName() {
        echo "$this->name $this->surname";
        if ($this->is_admin) {
            echo " (admin)";
        }
        echo "<br>";
    }
}

class Customer extends User {
    private $city, $state, $country;

    public function __construct($name, $surname, $username) {
        parent::__construct($name, $surname, $username);
    }

    public function setCity($city) {
        $this->city = $city;
    }

    public function getCity() {
        return $this->city;
    }

    public function setState($state) {
        $this->state = $state;
    }

    public function getState() {
        return $this->state;
    }

    public function setCountry($country) {
        $this->country = $country;
    }

    public function getCountry() {
        return $this->country;
    }

    public function location() {
        return "$this->city, $this->state, $this->country";
    }
}

class AdminUser extends User {
    public function __construct($name, $surname, $username) {
        parent::__construct($name, $surname, $username);
        $this->is_admin = true;
    }
}

$user = new User("Ram", "Sharma", "ram");
$admin = new AdminUser("Hari", "Shrestha", "hari");
$customer = new Customer("Sita", "Maharjan", "sita");

$customer->setCity("Kathmandu");
$customer->setState("Bagmati");
$customer->setCountry("Nepal");

echo "<h3>User</h3>";
$user->fullName();
echo "Is Admin: ".($user->isAdmin() ? "Yes" : "No");

echo "<h3>Admin User</h3>";
$admin->fullName();
echo "Is Admin: ".($admin->isAdmin() ? "Yes" : "No");

echo "<h3>Customer</h3>";
$customer->fullName();
echo "Is Admin: ".($customer->isAdmin() ? "Yes" : "No");
echo "<br>Location: ".$customer->location();
?>
