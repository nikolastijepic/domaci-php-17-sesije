<?php

require_once 'modeli/session.php';
$trenutna = basename($_SERVER['PHP_SELF']);

?>

<nav>

    <a href="index.php">

        Početna

    </a>

    | <a href="proizvodi.php" style="<?= $trenutna === 'proizvodi.php' ? 'font-weight:bold;' : '' ?>">

        Proizvodi

    </a>

    <?php if(isset($_SESSION['email'])): ?>

        | <span>Zdravo <?= htmlspecialchars($_SESSION['email']) ?></span>

        | <a href="modeli/prekiniSesiju.php">

            Odjavi se

        </a>

    <?php else: ?>

        | <a href="prijava.php" style="<?= $trenutna === 'prijava.php' ? 'font-weight:bold;' : '' ?>">

            Prijavi se

        </a>

        | <a href="registracija.php" style="<?= $trenutna === 'registracija.php' ? 'font-weight:bold;' : '' ?>">

            Registruj se

        </a>

    <?php endif; ?>

</nav>

<hr>