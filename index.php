
<?php
class hero {
    public $namahero;
    public $jurus;
    public $health;

    public function gunakanjurus() {
        echo $this->namahero . " menggunakan jurus " . $this->jurus . "<br>";
    }
}

// Object 1
$hero1 = new hero();
$hero1->namahero = "johson";
$hero1->jurus = "tabrak";
$hero1->health = 100;

// Object 2
$hero2 = new hero();
$hero2->namahero = "melisa";
$hero2->jurus = "santet";
$hero2->health = 100;

// Object 3
$hero3 = new hero();
$hero3->namahero = "yuzong";
$hero3->jurus = "Unggas";
$hero3->health = 100;

// Memanggil method
$hero1->gunakanjurus();
$hero2->gunakanjurus();
$hero3->gunakanjurus();
?>
