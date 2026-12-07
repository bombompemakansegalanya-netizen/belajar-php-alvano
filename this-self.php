<?php

class Hero {
    public $namaHero;
    public $jurus;
    public $health;

    public static $jumlah_hero=0;

    public function __construct ($namaHero, $jurus, $health){
        $this -> namaHero = $namaHero;
        $this -> jurus = $jurus;
        $this -> health = $health;

        self::$jumlah_hero++;
    }

    public function __destruct (){
        echo "objek Hero <b> {$this->namaHero}</b> telah dihapus dari memori komputer. <br>";
    }

    public function gunakanJurus (){
        echo $this -> namaHero . ($this -> health) . "gunakan jurus" . $this -> jurus . "<br>";
    }

    public static function getJumlahHero (){

    return self::$jumlah_hero;
    }
}

$hero1 = new Hero ("Johnson", "tabrak", 100);
$hero2 = new Hero ("Melissa", "santet", 100);
$hero3 = new Hero ("yuzhong", "naga", 100);

$hero1 -> gunakanJurus();
$hero2 -> gunakanJurus();
$hero3 -> gunakanJurus();

echo "<hr>";

echo "Total Hero yang berhasil dibuat: " . Hero::getJumlahHero()."hero . <br>";

unset ($hero1);

if (isset($hero1)){
    echo "status: objek masih ada di memori. <br>";
} 
else {
    echo "<b> objek sudah tidak ada di memori : </b> variabel dan objek";
}

exit;

?>