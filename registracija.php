<?php

require_once 'modeli/session.php';
require_once 'navbar.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registracija</title>
</head>
<body>
    <form action="modeli/registracijaAction.php" method="POST">
        <div>
            <label for="email">Email:</label><br>
            <input type="email" name="email" id="email" placeholder="Unesite vas email" required>
        </div>
        <div>
            <label for="lozinka">Lozinka:</label><br>
            <input type="text" name="lozinka" id="lozinka" placeholder="Unesite lozinku" required>
        </div>
        <div>
            <button>Registruj se</button>
        </div>
    </form>
</body>
</html>