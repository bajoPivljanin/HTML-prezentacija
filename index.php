<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Marko Bajagic,26124016">
    <meta name="description" content="Internet prezentacija studenta">
    <meta name="robots" content="index, follow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gantari:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <title>Početna</title>
</head>
<body>
<header>
    <a href="index.php">Pocetna</a>
    <a href="o-meni.html">O meni</a>
    <a href="linkovi.html">Linkovi</a>
    <a href="radovi.html">Projekti</a>
    <a href="sport.html">Sport</a>
    <a href="grad.html">Grad</a>
    <a href="skolovanje.html">Školovanje</a>
    <a href="auto.html">Automobili</a>
</header>
    <section class="home-hero animate__animated animate__fadeIn">
        <h1>Dobrodošli na moju prezentaciju!</h1>
        <h2>Marko Bajagić, Subotica - VTŠ </h2>
        <h2><?php
            echo date("d.m.Y.");
            ?></h2>
    </section>
</body>
</html>
