<?php

require_once "baza.php";

if(!isset($_POST['email']) || empty($_POST['email'])){
    die("Niste uneli email!");
}

if(!isset($_POST['sifra']) || empty($_POST['sifra'])){
    die("Niste uneli lozinku!");
}

$email = $_POST['email'];
$sifra = $_POST['sifra'];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Niste uneli ispravan email!");
}

$rezultat = $baza->query(" INSERT INTO korisnici (email, sifra) VALUES ('$email', '$sifra') ");

if ($rezultat) {
    echo "Uspešno ste se registrovali!";
} else {
    echo "Greška prilikom registracije!";
}