<?php

require_once 'modeli/session.php';
require_once 'navbar.php';
require_once 'modeli/pretragaAction.php';

$rezultat = null;

if (!empty($_GET['pretraga'])) {
    $rezultat = pretrazi($_GET['pretraga']);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pretraga</title>
</head>
<body>

<form method="GET">
    <input type="text" name="pretraga" placeholder="Unesite pojam" required>
    <button>Pretraži</button>
</form>

<hr>

<?php if($rezultat): ?>

    <?php foreach ($rezultat as $proizvod): ?>

        <div>
            <h1><?=  $proizvod['album'] ?></h1>
            <h2><?=  $proizvod['izvodjac'] ?></h2>
            <p>Opis: <?= $proizvod['opis'] ?></p>
            <p>Cena: <?= $proizvod['cena'] ?></p>
            <p><?= $proizvod['kolicina'] > 0 ? "Na stanju: " . $proizvod['kolicina'] : "Nema na stanju" ?></p>

            <a href="proizvod.php?id=<?= $proizvod['id'] ?>&from=pretraga">
                Pogledaj proizvod
            </a>
        </div>

        <hr>

    <?php endforeach; ?>

<?php endif; ?>

</body>
</html>