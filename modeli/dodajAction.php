<?php

require_once "baza.php";

if(!isset($_POST['album']) || empty($_POST['album'])){
    die("Niste uneli ime albuma!");
}
if(!isset($_POST['izvodjac']) || empty($_POST['izvodjac'])){
    die("Niste uneli ime izvodjaca!");
}
if(!isset($_POST['godina']) || empty($_POST['godina'])){
    die("Niste uneli godinu izdanja!");
}
if(!isset($_POST['zanr']) || empty($_POST['zanr'])){
    die("Niste uneli zanr!");
}
if(!isset($_POST['cena']) || empty($_POST['cena'])){
    die("Niste uneli cenu!");
}
if(!isset($_POST['kolicina']) || empty($_POST['kolicina'])){
    die("Niste uneli kolicinu!");
}

$album = $_POST['album'];
$izvodjac = $_POST['izvodjac'];
$opis = !empty($_POST['opis']) ? $_POST['opis'] : null;
$godina = $_POST['godina'];
$zanr = $_POST['zanr'];
$cena = $_POST['cena'];
$kolicina = $_POST['kolicina'];

if (!is_numeric($cena)) {
    die("Cena mora biti broj!");
}
if (!is_numeric($kolicina)) {
    die("Kolicina mora biti broj!");
}

$rezultat = $baza->query(" INSERT INTO cd (album, izvodjac, opis, godina, zanr, cena, kolicina) VALUES ('$album', '$izvodjac', '$opis', '$godina', '$zanr', $cena, $kolicina) ");

if($rezultat) {
    echo "Uspesno ste dodali CD!";
} else {
    die("Greska prilikom dodavanja CD-a: " . $baza->error);
}