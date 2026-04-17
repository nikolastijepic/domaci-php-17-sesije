<?php

require_once 'modeli/session.php';
require_once 'navbar.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodaj CD</title>
</head>
<body>
    <form action="modeli/dodajAction.php" method="POST">
        <div>
            <label for="album">Ime albuma:</label><br>
            <input type="text" name="album" id="album" placeholder="Unesite ime albuma" required>
        </div>
        <div>
            <label for="izvodjac">Ime izvodjaca:</label><br>
            <input type="text" name="izvodjac" id="izvodjac" placeholder="Unesite ime izvodjaca" required>
        </div>
        <div>
            <label for="opis">Opis:</label><br>
            <textarea name="opis" rows="5" cols="20"></textarea>
        </div>
        <div>
            <label for="godina">Godina izdanja:</label><br>
            <input type="text" name="godina" id="godina" placeholder="Unesite godinu izdanja" required>
        </div>
        <div>
            <label for="zanr">Zanr:</label><br>
            <select name="zanr" id="zanr" required>
            <option disabled selected>-- Izaberi zanr --</option>
            <option value="rap">Rap</option>
            <option value="hip-hop">Hip-Hop</option>
            <option value="pop">Pop</option>
            <option value="rock">Rock</option>
            <option value="jazz">Jazz</option>
            <option value="electronic">Electronic</option>
        </select>
        </div>
        <div>
            <label for="cena">Cena:</label><br>
            <input type="text" name="cena" placeholder="Unesite cenu" required>
        </div>
        <div>
            <label for="kolicina">Kolicina:</label><br>
            <input type="text" name="kolicina" placeholder="Unesite kolicinu na stanju" required>
        </div>
        <div>
            <button>Dodaj</button>
        </div>
    </form>
</body>
</html>