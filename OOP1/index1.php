<?php
$a = "aurel";
echo $a;
echo "<br>";


class Mobil{
    //access modifier
    //variable = attribute
    public $merek = "lambo";
    
    // function = methods
    function jalan($move){
    return $move;

    }
}

// instansuasu = instance
$a = new Mobil;

// object
echo $a->merek;
echo "<br>";
echo $a->jalan("jalan ke kanan");

?>