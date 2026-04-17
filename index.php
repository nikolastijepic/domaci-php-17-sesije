<?php

require_once 'modeli/session.php';

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Shop</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, sans-serif;
            background: #f4f3ef;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            padding: 2rem;
        }

        .container {
            display: flex;
            flex-direction: column;
            gap: 24px;
            width: 100%;
            max-width: 480px;
        }

        .header h1 {
            font-size: 22px;
            font-weight: 500;
            margin-bottom: 4px;
        }

        .header p {
            font-size: 14px;
            color: #6b6a65;
        }

        .section {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .section-label {
            font-size: 11px;
            font-weight: 500;
            color: #9b9a95;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .nav-card {
            background: #ffffff;
            border: 0.5px solid rgba(0, 0, 0, 0.12);
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            text-decoration: none;
            color: #1a1a18;
            font-size: 15px;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: background 0.15s, border-color 0.15s;
        }

        .nav-card:hover {
            background: #f4f3ef;
            border-color: rgba(0, 0, 0, 0.25);
        }

        .nav-card.accent {
            background: #e6f1fb;
            border-color: rgba(24, 95, 165, 0.3);
            color: #185fa5;
        }

        .nav-card .arrow {
            opacity: 0.4;
            font-size: 18px;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
    </style>
</head>
<body>
    <div class="container">

        <div class="header">

            <h1>Music Shop</h1>

            <?php if(isset($_SESSION['email'])): ?>

                <p>Zdravo <?= $_SESSION['email'] ?></p>

            <?php else: ?>

                <p>Dobrodošli u naš online shop</p>

            <?php endif; ?>

        </div>

        <div class="section">
            <span class="section-label">Proizvodi</span>
            <a href="pretraga.php" class="nav-card accent">
                Pretraga <span class="arrow">→</span>
            </a>
            <div class="row">
                <a href="proizvodi.php" class="nav-card">
                    Proizvodi <span class="arrow">→</span>
                </a>
                <a href="dodaj.php" class="nav-card">
                    Dodaj proizvod <span class="arrow">→</span>
                </a>
            </div>
        </div>

        <div class="section">
            <span class="section-label">Nalog</span>

            <?php if(isset($_SESSION['email'])): ?>

                <a href="modeli/prekiniSesiju.php" class="nav-card accent">
                    Odjavi se <span class="arrow">→</span>
                </a>

            <?php else: ?>

                <div class="row">
                    <a href="prijava.php" class="nav-card">
                        Prijavi se <span class="arrow">→</span>
                    </a>
                    <a href="registracija.php" class="nav-card">
                        Registruj se <span class="arrow">→</span>
                    </a>
                </div>

            <?php endif; ?>

        </div>

    </div>
</body>
</html>