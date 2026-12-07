<?php

class Hero {

    // 1. PUBLIC: Bisa diakses dari mana saja
    public $nama;

    // 2. PROTECTED: Bisa diakses class induk dan turunannya
    protected $jurus;

    // 3. PRIVATE: Hanya bisa diakses di dalam class Hero
    private $health;

    // Properti statis milik class
    public static $jumlah_hero = 0;

    // CONSTRUCTOR
    public function __construct($nama, $jurus, $health) {

        $this->nama = $nama;
        $this->jurus = $jurus;
        $this->health = $health;

        self::$jumlah_hero++;

        echo "hero {$this->nama} berhasil dibuat.<br>";
    }

    // DESTRUCTOR
    public function __destruct() {

        echo "Objek hero {$this->nama} telah dihapus.<br>";
    }

    // Method PUBLIC
    public function gunakanjurus() {

        // Bisa mengakses private karena berada di class Hewan
        echo $this->nama . " jurus " . $this->health. "<br>";
    }

    // Method PUBLIC untuk menampilkan data
    public function tampilkanData() {

        echo "Nama: " . $this->nama . "<br>";
        echo "Jurus: " . $this->jurus. "<br>";
        echo "health: " . $this->health . "<br>";
    }

    // Method STATIC
    public static function getJumlahhero() {

        return self::$jumlah_hero;
    }
}

// CLASS TURUNAN (CHILD CLASS)

class hero1 extends Hero {

    // Method PUBLIC milik class hero
    public function tampilkanInfohero() {

        echo "<b>Informasi hero</b><br>";

        // PUBLIC: Bisa diakses
        echo "Nama: " . $this->nama . "<br>";

        // PROTECTED: Bisa diakses oleh class turunan
        echo "Jurus: " . $this->jurus . "<br>";

        // PRIVATE: Tidak bisa diakses langsung dari class turunan
        // echo $this->health; // Akan menghasilkan error ();
    }
}

// Objek dari class 
$hero = new hero1("nama", "jurus", "helath");

// Objek dari class induk
$hero1 = new Hero("johson", "Menabrak", "100");
$hero2 = new Hero("melissa", "santet", "100");
$hero3 = new Hero("yuzong", "naga", "100");

echo "<hr>";

// Memanggil method class turunan
$hero->tampilkanInfohero();

echo "<hr>";

// Memanggil method class induk
$hero1->gunakanjurus();
$hero2->gunakanjurus();
$hero3->gunakanjurus();

echo "<hr>";

// MENGAKSES PROPERTI PUBLIC

echo "Nama hero1: " . $hero1->nama . "<br>";

// Protected dan private tidak bisa diakses langsung dari luar class
// echo $hero->jurus; // ERROR
// echo $hero->health; // ERROR

echo "<hr>";

// MENGAKSES PROPERTI STATIC

echo "Total hewan yang berhasil dibuat: "
    . Hero::getJumlahHero() . " hero.<br>";

echo "<hr>";

// MENGHAPUS OBJEK

unset($hero1);

if (isset($hero1)) {

    echo "Objek masih ada di memori.<br>";

} else {

    echo "Objek hero sudah tidak ada di memori.<br>";
}

?>