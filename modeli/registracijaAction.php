<?php

require_once "baza.php";

if(!isset($_POST['email']) || empty($_POST['email'])){
    die("Niste uneli email!");
}

if(!isset($_POST['lozinka']) || empty($_POST['lozinka'])){
    die("Niste uneli lozinku!");
}

$email = trim($_POST['email']);
$lozinka = password_hash($_POST['lozinka'], PASSWORD_BCRYPT);

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Niste uneli ispravan email!");
}

$rezultat = $baza->query("SELECT * FROM korisnici WHERE email = '$email'");

if ($rezultat->num_rows >= 1) {
    die("Vec postoji korisnik sa ovom email adresom!");
} else {
    echo "Uspesno ste se registrovali!";
    $rezultat = $baza->query(" INSERT INTO korisnici (email, lozinka) VALUES ('$email', '$lozinka') ");
}