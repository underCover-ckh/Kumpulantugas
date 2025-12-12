<?php
    function salam1(){
        for($i = 1; $i <= 3; $i++){
            echo "Saya Bahagia Hari Ini <br>";
        }
    }

    function salam2($nama){
        echo "Halo $nama! Kamu Bahagia Hari Ini!";
    }

    echo salam1();
    echo ("<br>");
    echo salam2("Fyan");

    echo ("<br>");
    echo ("<br>");
    echo ("<br>");

    //Expert
    function jumlahumur($umur){
        $ang1 = substr($umur, 0,1);
        $ang2 = substr($umur, 1,1);
        $jumlah = $ang1 + $ang2;
        return "Jumlah Umur = $jumlah";
    }

    echo jumlahumur(55);
?>