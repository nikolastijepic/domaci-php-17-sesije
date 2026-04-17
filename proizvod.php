<?php

require_once 'modeli/session.php';
require_once 'navbar.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Nije prosledjen ID proizvoda");
}

require_once "modeli/baza.php";

$idProizvoda = $_GET['id'];

$rezultat = $baza->query("SELECT * FROM cd WHERE id = $idProizvoda");

if($rezultat->num_rows == 0) {
    die("Ovaj proizvod ne postoji");
}

$proizvod = $rezultat->fetch_assoc();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <div>
        <h1><?=  $proizvod['album'] ?></h1>
        <h2><?=  $proizvod['izvodjac'] ?></h2>
        <p>Opis: <?= $proizvod['opis'] ?></p>
        <p>Cena: <?= $proizvod['cena'] ?></p>
        <p><?= $proizvod['kolicina'] > 0 ? "Na stanju: " . $proizvod['kolicina'] : "Nema na stanju" ?></p>
        <?php
$nazad = $_SERVER['HTTP_REFERER'] ?? 'proizvodi.php';
?>

<a href="<?= $nazad ?>">← Nazad</a>
    </div>
</body>
</html>