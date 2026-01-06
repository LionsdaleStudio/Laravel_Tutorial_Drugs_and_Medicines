<?php

class Animal
{

    public static function create() {
        echo "létrehozok valamit";
    }

    protected $name = null;
    protected $diet = null;

}

class Predator extends Animal
{

    public function __construct($nev)
    {
        $name = $nev;
        $diet = "Meat";
    }
    public function hunt() {
        echo "im hunting";
    }

    public function __destruct(){
        echo "Lefut, ha törlök egy Predator osztály példányt.";
    }
}

$oroszlan = new Predator("Simba");
$oroszlan->hunt();
Animal::create();