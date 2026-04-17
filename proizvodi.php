<?php

require_once 'modeli/session.php';
require_once 'navbar.php';
require_once "modeli/baza.php";

$rezultat = $baza->query("SELECT * FROM cd");
$proizvodi = $rezultat->fetch_all(MYSQLI_ASSOC);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proizvodi</title>
</head>
<body>
    <?php foreach($proizvodi as $proizvod): ?>
    <div>
        <h1><?=  $proizvod['album'] ?></h1>
        <h2><?=  $proizvod['izvodjac'] ?></h2>
        <p>Opis: <?= $proizvod['opis'] ?></p>
        <p>Cena: <?= $proizvod['cena'] ?></p>
        <p><?= $proizvod['kolicina'] > 0 ? "Na stanju: " . $proizvod['kolicina'] : "Nema na stanju" ?></p>
        <a href="proizvod.php?id=<?= $proizvod['id'] ?>">Pogledaj proizvod</a>
    </div>
    <hr>
    <?php endforeach; ?>
</body>
</html>