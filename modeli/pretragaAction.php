<?php

require_once  'baza.php';

function pretrazi($unos) {

    $unos = trim($unos);
    $pojmovi = explode(" ", $unos);

    $sql = "SELECT * FROM cd WHERE ";

    foreach ($pojmovi as $pojam) {
        $sql .= "(album LIKE '%$pojam%' 
            OR izvodjac LIKE '%$pojam%' 
            OR godina LIKE '%$pojam%' 
            OR zanr LIKE '%$pojam%') AND ";
    }

    $sql = rtrim($sql, " AND ");

    global $baza;
    return $baza->query($sql);
}