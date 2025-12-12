<?php

    //Begginer - Inntermediate

    echo("Begginer - Intermediate");
    echo("<br>");
    $nama = "Fian Syofiana Setiadi";
    $umur = 16;

    $jumlahUmur = 1 + 6;

    echo("$nama, $umur");
    echo("<br>");
    echo("$jumlahUmur");
    echo("<br>");
    echo("<br>");

    //Expert
    echo("Expert");
    echo("<br>");

    $nama1 = "Aiden Fansyson";
    $no = 83142638134;

    echo($nama1);
    echo("<br>");
    var_dump($nama1);
    echo("<br>");
    $angka_saja = str_replace('-', '', $no);
    $nilai = 0;

    echo "$angka_saja = ";
    for ($i = 0; $i < strlen($angka_saja); $i++) {
        $nilai += (int)$angka_saja[$i];
    }
    echo $nilai;



?>