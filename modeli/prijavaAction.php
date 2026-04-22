<?php

if (!isset($_POST['email']) || empty($_POST['email'])) {
    die("Niste uneli email");
}

if (!isset($_POST['lozinka']) || empty($_POST['lozinka'])) {
    die("Niste uneli lozinku");
}

require_once "baza.php";
require_once 'session.php';

$email = trim($_POST['email']);
$lozinka = $_POST['lozinka'];

$rezultat = $baza->query("SELECT * FROM korisnici WHERE email = '$email'");

if($rezultat->num_rows === 1) {
    $korisnik = $rezultat->fetch_assoc();
    $verifikovanaLozinka = password_verify($lozinka, $korisnik['lozinka']);
    
    if($verifikovanaLozinka === true) {
        $_SESSION['email'] = $korisnik['email'];
        header("Location: ../index.php");
        exit;
    } else {
        echo "Pogresna lozinka!";
    }
} else {
    echo "Korisnik ne postoji";
}