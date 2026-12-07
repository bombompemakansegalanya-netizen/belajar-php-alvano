<?php

class Hero {
    public $namaHero;
    public $jurus;
    public $health;

    public function __construct ($namaHero, $jurus, $health){
        $this -> namaHero = $namaHero;
        $this -> jurus = $jurus;
        $this -> health = $health;
    }
    public function gunakanJurus (){
        echo $this -> namaHero . "gunakan jurus" . $this -> jurus . "<br>";
    }
}

$hero1 = new Hero ("Johnson", "tabrak", 100);

$hero1 -> gunakanJurus ();

?>